# 🚨 SOS Emergency System - Restructured Edition

## Overview

This is a **fast, user-triggered emergency response system** designed to simulate real-world SOS workflows. The entire system has been restructured for simplicity, security, and speed.

**Key Improvement**: From 5+ manual steps → Single SOS button + auto-detection + instant incident creation

---

## 🆕 New File Structure

```
/SOS-Emergency-System (root)
├── index.php              ← SOS Button Landing (START HERE)
├── report.php             ← Incident Type Selection
├── submit_incident.php    ← Backend API (unified call + incident creation)
├── dashboard.php          ← View & Manage Incidents
├── assign_team.php        ← Assign Rescue Teams
├── add_casualty.php       ← Record Casualties
├── db.php                 ← Single Database Connection
├── api_assign_team.php    ← Team Assignment API
├── api_add_casualty.php   ← Casualty Management API
├── style.css              ← Unified Stylesheet
├── MIGRATION.sql          ← Database schema update
├── Backend/ (deprecated)  ← Old API files (kept for reference)
├── Fronted_/ (deprecated) ← Old HTML files (kept for reference)
└── README.md              ← This file
```

---

## 🚀 Quick Start

### 1. **Database Setup**

Execute the migration SQL in phpMyAdmin or MySQL Workbench:

```sql
ALTER TABLE incident ADD COLUMN Description TEXT AFTER City;
```

This adds a `Description` column to the incident table for storing "Other" type incident details.

**Verify**:
```sql
DESC incident;
-- Should show Description column between City and Reported_At
```

### 2. **Access the System**

Open in browser:
```
http://localhost/SOS-Emergency-System/
```

### 3. **Complete One Emergency Flow**

```
1. Click "SOS BUTTON" on index.php
   ↓
2. Browser requests location permission → Grant it
   ↓
3. Redirected to report.php with your coordinates
   ↓
4. Select incident type (Fire, Flood, Accident, Earthquake, Other)
   ↓
5. If "Other", describe the emergency (optional voice input)
   ↓
6. Click "Submit Report"
   ↓
7. Instant redirect to dashboard.php showing your incident
   ↓
8. From dashboard, assign teams and record casualties
```

---

## 📱 Workflow Diagram

```
START                       End User Perspective
 │                          ────────────────────────────
 ├─ index.php               Press SOS button (one click)
 │   └─ Geolocation         Browser requests location
 │       ↓
 ├─ report.php              Select incident type
 │   └─ Form submission     ↓
 │       ↓
 ├─ submit_incident.php     (Backend)
 │   ├─ INSERT emergency_call
 │   ├─ GET LAST_INSERT_ID()
 │   └─ INSERT incident
 │       ↓
 ├─ dashboard.php           View all incidents
 │   ├─ assign_team.php     → Assign teams
 │   └─ add_casualty.php    → Record casualties
 │       ↓
 └─ INCIDENT MANAGED
```

---

## 🔑 Key Features

### ✅ Fast & Automated
- **One-click reporting** - SOS button triggers everything
- **Auto-location capture** - Browser geolocation API
- **Instant incident creation** - Call + Incident created in one request
- **No manual ID entry** - System auto-links call to incident

### ✅ Security Improvements
- **All prepared statements** - SQL injection protection
- **Input validation** - Server-side checks
- **Standardized APIs** - JSON response format
- **Error handling** - Graceful failures

### ✅ User-Friendly
- **Minimal steps** - 4 pages total
- **Clear UI** - Emergency context (red, large buttons)
- **Voice input** - Optional Web Speech API support
- **Real-time dashboard** - Auto-refresh every 30 seconds

### ✅ No Duplication
- **Single db.php** - One database connection file
- **Single style.css** - All unified styling
- **No duplicate code** - DRY principles applied
- **Consolidated APIs** - Cleaner backend

---

## 📊 File Descriptions

### Frontend Pages

**index.php**
- Landing page with prominent SOS button
- Captures browser geolocation
- Redirects to report.php with coordinates

**report.php**
- Displays 5 incident type buttons (Fire, Flood, Accident, Earthquake, Other)
- Auto-fills latitude/longitude from URL parameters
- Shows optional description textarea for "Other" type
- Includes Web Speech API for voice-to-text (optional)

**dashboard.php**
- Lists all incidents in table format
- Shows incident stats (total, active, casualties)
- Quick action links: Assign Team, Add Casualty
- Auto-refreshes every 30 seconds

**assign_team.php**
- Form to assign rescue teams to incidents
- Shows incident details at top
- Dynamic team list fetched from database
- Indicates already-assigned teams
- Updates team status to 'Deployed'

**add_casualty.php**
- Form to record casualties for an incident
- Auto-fetches incident details
- Dynamic hospital dropdown from database
- Triage color selection (Red, Yellow, Green, Black)
- Calculates and displays next sequence number

### Backend

**db.php**
- Single, unified database connection file
- Replaces duplicate db_connect.php files
- Configuration: MySQL 127.0.0.1:3307, sos_audit_system
- UTF8MB4 charset

**submit_incident.php**
- **Unified API endpoint** (merged from api_log_call.php + api_incident_action.php)
- Handles POST requests
- Step 1: Inserts into emergency_call table
- Step 2: Gets LAST_INSERT_ID() for Call_ID
- Step 3: Inserts into incident table with Call_ID as Trigger_Call_ID
- Returns JSON: {status, message, data}
- Sets default severity to 3, status to 'Active'

**api_assign_team.php**
- Assigns rescue teams to incidents
- Checks for duplicate assignments
- Updates team status to 'Deployed'
- Returns "SUCCESS" or error message

**api_add_casualty.php**
- Adds casualties to incidents
- Auto-calculates sequence number
- Validates incident and hospital exist
- Returns "SUCCESS" or error message

### Styling

**style.css**
- **9.6 KB** unified stylesheet
- Covers all pages and components
- Color-coded severity badges (1-5)
- Status badges (Active, Controlled, Closed)
- Triage color badges (Red, Yellow, Green, Black)
- Responsive design (mobile-friendly)
- Emergency red SOS button styling

### Database Migration

**MIGRATION.sql**
- Contains the ALTER TABLE statement
- Adds Description column to incident table
- Run this before deploying changes

---

## 🔧 Configuration

### Database Connection (db.php)

```php
$servername = "127.0.0.1";
$username = "root";
$password = "";           // Change if your MySQL has a password
$dbname = "sos_audit_system";
$port = 3307;            // Change if your MySQL port differs
```

**To change**:
1. Open db.php
2. Update $servername, $username, $password, $dbname, $port
3. Save and test

---

## 📋 Database Schema (Updated)

### incident table (NEW COLUMN)
```sql
Table: incident
├── Incident_ID (INT, Primary Key, Auto-increment)
├── Trigger_Call_ID (INT, Foreign Key → emergency_call.Call_ID)
├── Type (ENUM: Fire, Flood, Accident, Earthquake, Other)
├── Severity (TINYINT: 1-5)
├── City (VARCHAR 100)
├── Description (TEXT) ← NEW!
├── Reported_At (DATETIME, Default: NOW())
└── Status (ENUM: Active, Controlled, Closed, Default: Active)
```

All other tables remain unchanged.

---

## 🧪 Testing Checklist

### ✓ Unit Tests

- [ ] **index.php**: Click SOS button → Location captured → Redirects to report.php
- [ ] **report.php**: All 5 incident types clickable → Correct styling applied
- [ ] **report.php "Other"**: Textarea appears → Voice input button shows (if supported)
- [ ] **submit_incident.php**: Receives POST → Inserts to both tables → Returns JSON success
- [ ] **dashboard.php**: Lists all incidents → Stats update → Links work
- [ ] **assign_team.php**: Form loads → Teams populate → Assignment succeeds
- [ ] **add_casualty.php**: Form loads → Hospitals populate → Casualty added

### ✓ End-to-End Test

1. Open http://localhost/SOS-Emergency-System/index.php
2. Click "SOS BUTTON"
3. Grant location permission (or allow without)
4. Select "Fire" from report.php
5. Click "Submit Report"
6. Verify incident appears on dashboard.php
7. Click "Assign Team" on the incident
8. Select a team and assign
9. Check database: `SELECT * FROM incident ORDER BY Incident_ID DESC LIMIT 1;`
10. Verify Trigger_Call_ID, Type, Severity, Description are correct

---

## 🐛 Troubleshooting

### "Database connection failed"
- **Cause**: MySQL not running or credentials wrong
- **Fix**: Start MySQL server, verify credentials in db.php

### "Location not captured"
- **Cause**: Browser geolocation denied or not supported
- **Fix**: Grant permission in browser, or continue without location (lat=0, lng=0)

### "Incident not found" when assigning team
- **Cause**: Wrong incident_id parameter in URL
- **Fix**: Access assign_team.php through dashboard.php action links

### "Team already assigned"
- **Cause**: Attempting to assign same team twice
- **Fix**: Use action links from dashboard to see already-assigned teams

### Form not submitting
- **Cause**: JavaScript console errors, missing required fields
- **Fix**: Check browser console (F12) for errors, verify all required fields filled

---

## 🚀 Performance Notes

- **Dashboard auto-refresh**: 30 seconds (changes in submit_incident.php:  setInterval(location.reload(), 30000);)
- **Geolocation timeout**: ~10 seconds (browser default)
- **Database queries**: All use prepared statements (indexed lookups)

---

## 📝 Notes for Developers

### Adding a New Incident Type
1. Update incident table enum: `ALTER TABLE incident MODIFY Type ENUM(..., 'NewType');`
2. Add button in report.php
3. Add emoji in dashboard.php incident type display
4. No other changes needed

### Changing Severity Levels
1. Currently 1-5 scale in submit_incident.php (default 3)
2. To change default: Edit submit_incident.php line `$severity = 3;`
3. CSS color classes: severity-1, severity-2, etc. (in style.css)

### Adding Hospitals Dynamically
- Hospitals are already fetched dynamically in add_casualty.php
- New hospitals auto-appear in dropdown without code changes

---

## 🔒 Security Checklist

- ✅ All SQL queries use prepared statements
- ✅ Input validation before database operations
- ✅ Error messages don't expose DB structure
- ✅ No hardcoded sensitive data (except localhost config)
- ✅ CORS headers not needed (same-origin)
- ⚠️ TODO: Consider adding user authentication (currently none)
- ⚠️ TODO: Consider adding HTTPS requirement (for geolocation)

---

## 📚 API Reference

### POST /submit_incident.php

**Parameters**:
```
latitude (float, required)     - Location latitude
longitude (float, required)    - Location longitude
type (string, required)        - Incident type (Fire, Flood, Accident, Earthquake, Other)
description (string, optional) - Description (required if type='Other')
```

**Response**:
```json
{
  "status": "success|error",
  "message": "...",
  "data": {
    "incident_id": 6,
    "call_id": 6,
    "type": "Fire",
    "latitude": 19.076090,
    "longitude": 72.877426
  }
}
```

### POST /api_assign_team.php

**Parameters**:
```
incident_id (int, required) - Incident ID
team_id (int, required)     - Team ID
```

**Response**: "SUCCESS" or "ERROR: ..."

### POST /api_add_casualty.php

**Parameters**:
```
incident_id (int, required)           - Incident ID
triage_color (string, required)        - Red, Yellow, Green, or Black
name (string, optional)                - Defaults to "Unknown"
age (int, optional)                    - 0-120
admitted_hospital_id (int, optional)   - Hospital ID
```

**Response**: "SUCCESS" or "ERROR: ..."

---

## 📞 Support

For issues, check:
1. Browser console (F12)
2. MySQL error logs
3. Database query execution (`SELECT * FROM incident;`)
4. File permissions on uploaded files

---

## ✨ Future Enhancements

1. **User Authentication** - Login system
2. **Role-Based Access** - Admin, Responder, Viewer
3. **Map Integration** - Leaflet/Mapbox display
4. **Real-time Updates** - WebSocket notifications
5. **Export Reports** - PDF/CSV incident reports
6. **Audit Logging** - Track all changes
7. **SMS Notifications** - Alert responders
8. **Mobile App** - Native iOS/Android app

---

## 📄 License & Attribution

SOS Emergency System - Restructured Edition v1.0
- Original codebase: Your Project
- Restructure: Automated refactoring for speed & security
- Database: MySQL/MariaDB

---

**Happy Emergency Responding! 🚨**
