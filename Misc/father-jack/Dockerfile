FROM python:3.9-slim

WORKDIR /app

# Install dependencies
COPY requirements.txt .
COPY token.txt /
RUN pip install --no-cache-dir -r requirements.txt

# Copy the bot code
COPY bot.py .

# Create images directory
RUN mkdir -p /app/images
COPY images /app/images

# Run the bot
CMD ["python", "bot.py"]