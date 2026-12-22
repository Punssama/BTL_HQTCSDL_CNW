IF DB_ID(N'ecomm_mini') IS NULL
BEGIN
    CREATE DATABASE [ecomm_mini]
    COLLATE Vietnamese_CI_AS;
end

GO

USE [ecomm_mini]
GO

IF OBJECT_ID(N'dbo.schema_migrations',N'u') IS NULL
BEGIN
    CREATE TABLE dbo.schema_migrations (
        version VARCHAR(50) NOT NULL PRIMARY KEY ,
        description NVARCHAR(255) NOT NULL ,
        applied_at DATETIME2 NOT NULL DEFAULT SYSDATETIME()
    )
end
GO

IF NOT EXISTS (SELECT 1 FROM dbo.schema_migrations WHERE version = '001')
BEGIN
    INSERT INTO dbo.schema_migrations (version, description)
    VALUES ('001', N'Init database and schema_migrations table');
END
GO

