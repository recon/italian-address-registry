FROM python:3.11-slim

# Install osmium-tool
RUN apt-get update && apt-get install -y osmium-tool && rm -rf /var/lib/apt/lists/*


# Set workdir
WORKDIR /app

# Install Python dependencies
COPY requirements.txt .
RUN pip install --no-cache-dir -r requirements.txt

# Copy app
COPY app.py .

EXPOSE 8000

CMD ["uvicorn", "app:app", "--host", "0.0.0.0", "--port", "8000"]
