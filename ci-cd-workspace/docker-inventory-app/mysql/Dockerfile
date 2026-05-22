# ============================================================ 
# Dockerfile — MySQL 8 Database Backend 
# ============================================================ 
  
FROM mysql:8.0 
  
# Copy the initialization SQL script into the Docker entrypoint 
# directory. Any .sql or .sh file placed here is automatically 
# executed the first time the container starts (when the data 
# volume is empty).

COPY init/01_schema.sql /docker-entrypoint-initdb.d/01_schema.sql 
  
# Expose the default MySQL port 
EXPOSE 3306 