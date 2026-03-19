-- SOS Emergency System - Database Migration
-- Add Description column to incident table
-- Execute this in phpMyAdmin or MySQL Workbench before deploying changes

ALTER TABLE incident ADD COLUMN Description TEXT AFTER City;

-- Verify the change
DESC incident;

-- Expected output should include:
-- Incident_ID | int(11)
-- Trigger_Call_ID | int(11)
-- Type | enum('Fire','Flood','Accident','Earthquake','Other')
-- Severity | tinyint(4)
-- City | varchar(100)
-- Description | text (NEW!)
-- Reported_At | datetime
-- Status | enum('Active','Controlled','Closed')
