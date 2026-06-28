FROM php:8.4-cli-alpine

WORKDIR /app

RUN addgroup -S app && adduser -S app -G app
COPY --chown=app:app public /app/public
RUN mkdir -p /app/storage/uploads && chown -R app:app /app/storage

USER app
EXPOSE 8080

CMD ["php", "-S", "0.0.0.0:8080", "-t", "/app/public", "/app/public/index.php"]
