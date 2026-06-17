FROM node:latest

RUN apt-get update && apt-get install -y \
    git \
    curl \
    wget \
    bash \
    && rm -rf /var/lib/apt/lists/*

WORKDIR /app

EXPOSE 3000 24678

CMD ["tail", "-f", "/dev/null"]