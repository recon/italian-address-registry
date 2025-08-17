<?php

namespace App\Repository;

use App\Entity\Street;
use App\Repository\Traits\NativeStatementTrait;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Doctrine\DBAL\Connection;

/**
 * @extends ServiceEntityRepository<Street>
 */
class StreetRepository extends ServiceEntityRepository
{

    use NativeStatementTrait;

    protected $importTableName = 'streets_import';

    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Street::class);
    }

    public function loadFromAnncsuCsv(string $csvPath, callable $outputCallback): void
    {

        $csvPath = addslashes($csvPath);
        $conn = $this->getEntityManager()->getConnection();

        $outputCallback("Creating temporary table...");
        $conn->executeStatement(<<<SQL
            DROP TABLE IF EXISTS {$this->importTableName};

            CREATE UNLOGGED TABLE IF NOT EXISTS {$this->importTableName} (
                codice_comune              text,
                codice_istat               text,
                progressivo_nazionale      bigint,
                codice_comunale            text,
                odonimo                    text,
                localita                   text,
                dizione_lingua1            text,
                dizione_lingua2            text,
                progressivo_accesso        bigint,
                codice_comunale_accesso    text,
                civico                     text,
                esponente                  text,
                specificita                text,
                metrico                    text,
                progressivo_snc            text,
                coord_x_comune             text,
                coord_y_comune             text,
                quota                      text,
                metodo                     text
            );

            TRUNCATE TABLE streets_import;
SQL
        );


        $outputCallback("Loading dataset...");
        $sql = <<<SQL
            COPY {$this->importTableName} (
                codice_comune,
                codice_istat,
                progressivo_nazionale,
                codice_comunale,
                odonimo,
                localita,
                dizione_lingua1,
                dizione_lingua2,
                progressivo_accesso,
                codice_comunale_accesso,
                civico,
                esponente,
                specificita,
                metrico,
                progressivo_snc,
                coord_x_comune,
                coord_y_comune,
                quota,
                metodo
            )
            FROM '{$csvPath}'
            WITH (
                FORMAT csv,
                DELIMITER ';',
                HEADER true
            )
SQL;
        $this->executeNativeStatement($sql);
    }


    public function processFromAnncsuImport(callable $outputCallback): void
    {
        $outputCallback("Adjusting format...");
        $sql = <<<SQL
            -- adjust format
            UPDATE {$this->importTableName}
            SET coord_x_comune = REPLACE(coord_x_comune, ',', '.')::double precision,
                coord_y_comune = REPLACE(coord_y_comune, ',', '.')::double precision,
                odonimo = TRIM(odonimo);
SQL;
        $this->executeNativeStatement($sql);


        $outputCallback("Split qualifier from the street name...");
        $sql = <<<SQL
            -- split qualifier from the street name
            ALTER TABLE {$this->importTableName}
                ADD COLUMN odonimo_qualificatore_computed TEXT,
                ADD COLUMN odonimo_nome_computed TEXT;

            UPDATE {$this->importTableName} SET
                odonimo_qualificatore_computed = trim(split_part(odonimo, ' ', 1)),
                odonimo_nome_computed = trim(substring(odonimo from position(' ' in odonimo) + 1));

            UPDATE {$this->importTableName} SET odonimo_qualificatore_computed = '' WHERE odonimo NOT LIKE '% %';
SQL;
        $this->executeNativeStatement($sql);

        $outputCallback("Add city to temp table...");
        $sql = <<<SQL
            -- add id_city to temp table
            ALTER TABLE {$this->importTableName} ADD id_city int;
            CREATE INDEX ON streets_import (id_city);

            UPDATE streets_import s
            SET id_city = c.id
            FROM city c
            WHERE c.cadastral_code = s.codice_comune;
SQL;
        $this->executeNativeStatement($sql);


        $outputCallback("Creating indexes...");
        $sql = <<<SQL
            CREATE INDEX ON {$this->importTableName} (codice_comune, odonimo_qualificatore_computed, odonimo_nome_computed, civico, esponente, metrico) NULLS DISTINCT ;
SQL;
        $this->executeNativeStatement($sql);


        $outputCallback("Synchronize qualifiers...");
        $sql = <<<SQL
            -- synchronize qualifiers
            -- (create temp table)
            CREATE TEMP TABLE streets_import_qualifiers AS
            SELECT DISTINCT odonimo_qualificatore_computed AS qualifier
            FROM {$this->importTableName}
            WHERE odonimo_qualificatore_computed IS NOT NULL;

            -- (add new records)
            INSERT INTO street_qualifier (name, is_active)
            SELECT qualifier, true
            FROM streets_import_qualifiers t
            LEFT JOIN street_qualifier q ON LOWER(q.name) = COALESCE(LOWER(t.qualifier), '')
            WHERE q.id IS NULL;

            -- (inactivate missing)
            UPDATE street_qualifier q
            SET is_active = false
            WHERE q.name NOT IN (SELECT qualifier FROM streets_import_qualifiers);

            DROP TABLE streets_import_qualifiers;
SQL;
        $this->executeNativeStatement($sql);


        $outputCallback("Synchronize streets...");
        $sql = <<<SQL
            -- synchronize streets
            -- (create temp table)
            CREATE TEMP TABLE streets_import_unique_streets AS
            SELECT DISTINCT codice_comune, codice_comunale, codice_istat, progressivo_nazionale, odonimo, odonimo_qualificatore_computed, odonimo_nome_computed
                FROM {$this->importTableName};

            -- add id_city to temp table
            ALTER TABLE streets_import_unique_streets ADD id_city int;

            -- create the necessary indexes
            CREATE INDEX ON streets_import_unique_streets (codice_comune, codice_comunale, codice_istat);
            CREATE INDEX ON streets_import_unique_streets (odonimo_nome_computed, codice_comune, odonimo_qualificatore_computed);
            CREATE INDEX ON streets_import_unique_streets (progressivo_nazionale);
            CREATE INDEX ON streets_import_unique_streets (odonimo_nome_computed, id_city, odonimo_qualificatore_computed);
            CREATE INDEX ON streets_import_unique_streets (codice_comune);


            UPDATE streets_import_unique_streets s
            SET id_city = c.id
            FROM city c
            WHERE c.cadastral_code = s.codice_comune;

            -- (add new streets)
            INSERT INTO street (city_id, qualifier_id, code_in_city, code_istat, name, name_fully_qualified, progressive_number, is_active)
            SELECT c.id, q.id, s.codice_comunale, s.codice_istat, s.odonimo_nome_computed, concat(s.odonimo_qualificatore_computed, ' ', s.odonimo_nome_computed), s.progressivo_nazionale, true
            FROM streets_import_unique_streets s
            INNER JOIN street_qualifier q ON q.name = s.odonimo_qualificatore_computed
            INNER JOIN city c ON s.id_city = c.id
            LEFT JOIN street sd on sd.name = s.odonimo_nome_computed AND sd.city_id = c.id AND sd.qualifier_id = q.id
            WHERE sd.id IS NULL;

            -- (inactivate missing, by name + administrative unit)
            UPDATE street sd
            SET is_active = false
            WHERE EXISTS (
                SELECT 1
                FROM street_qualifier q
                JOIN city c ON sd.city_id = c.id
                WHERE q.id = sd.qualifier_id
                  AND NOT EXISTS (
                      SELECT 1
                      FROM streets_import_unique_streets s
                      WHERE s.odonimo_nome_computed = sd.name
                        AND s.id_city = sd.city_id
                        AND s.odonimo_qualificatore_computed = q.name
                  )
            );

            -- (inactivate by progressive number)
            UPDATE street sdu
            SET is_active = false
            FROM street sd
            LEFT JOIN streets_import_unique_streets s ON sd.progressive_number::bigint = s.progressivo_nazionale::bigint
            WHERE s.progressivo_nazionale IS NULL;
SQL;
        $this->executeNativeStatement($sql);


        $outputCallback("Synchronize street numbers...");
        $sql = <<<SQL
            -- synchronize street numbers
            -- (add new numbers)
            INSERT INTO street_number (street_id, civic_number, exponent, metric, progressive_number, is_active)
            SELECT s.id, i.civico, i.esponente, i.metrico, i.progressivo_accesso, true
            FROM {$this->importTableName} i
            JOIN city c ON i.id_city = c.id
            JOIN street_qualifier sq ON i.odonimo_qualificatore_computed = sq.name
            JOIN street s ON s.city_id = c.id
             AND s.name = i.odonimo_nome_computed
             AND s.is_active = true
            ON CONFLICT (street_id, civic_number, exponent, metric) DO NOTHING;


            -- (inactivate missing numbers)
            UPDATE street_number sn
            SET is_active = false
            WHERE sn.is_active = true
            AND NOT EXISTS (
                SELECT 1
                FROM street s
                JOIN city c ON s.city_id = c.id
                JOIN street_qualifier sq ON s.qualifier_id = sq.id
                JOIN {$this->importTableName} i
                  ON i.codice_comune = c.cadastral_code
                     AND i.odonimo_qualificatore_computed = sq.name
                     AND i.odonimo_nome_computed = s.name
                     AND i.civico IS NOT DISTINCT FROM sn.civic_number
                     AND i.esponente IS NOT DISTINCT FROM sn.exponent
                     AND i.metrico IS NOT DISTINCT FROM sn.metric
                WHERE s.id = sn.street_id
                  AND s.is_active = true
            );
SQL;
        $this->executeNativeStatement($sql);


        $outputCallback("Refresh counters...");
        $sql = <<<SQL
            -- refresh counters
            UPDATE street s
            SET count_entrances = sub.cnt
            FROM (
                     SELECT street_id, COUNT(*) AS cnt
                     FROM street_number
                     GROUP BY street_id
                 ) sub
            WHERE s.id = sub.street_id;

SQL;
        $this->executeNativeStatement($sql);


        $outputCallback("Cleanup...");
        $sql = <<<SQL
            -- refresh counters
            DROP TABLE {$this->importTableName}

SQL;
        $this->executeNativeStatement($sql);
    }
}
