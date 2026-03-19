# 🚨 SOS Emergency System - Final Deployment Guide

## ✅ Fresh Start - Clean System

This is the **FINAL, CLEANED UP** version of the SOS Emergency System. All old/duplicate files have been archived.

---

## 📁 Current Project Structure

```
/SOS-Emergency-System/
├── 📄 index.php               ← START HERE (SOS Button)
├── 📄 report.php              ← Incident Type Selection
├── 📄 submit_incident.php     ← Backend API
├── 📄 dashboard.php           ← View Incidents
├── 📄 assign_team.php         ← Assign Teams
├── 📄 add_casualty.php        ← Record Casualties
├── 📄 db.php                  ← Database Connection
├── 📄 api_assign_team.php     ← API Endpoint
├── 📄 api_add_casualty.php    ← API Endpoint
├── 📄 style.css               ← Unified Stylesheet
├── 📄 MIGRATION.sql           ← Database Update
├── 📄 README.md               ← Project Info
├── 📄 RESTRUCTURE_README.md   ← Detailed Docs
├── 📄 DEPLOYMENT_GUIDE.md     ← This File
├── 📄 .gitignore              ← Git Ignore Rules
│
└── 📁 Backend.deprecated/     ← OLD (Not Used)
└── 📁 Fronted_.deprecated/    ← OLD (Not Used)
```

---

## 🚀 QUICK START (5 Minutes)

### Step 1: Database Migration

Run this SQL in **phpMyAdmin**:

```sql
ALTER TABLE incident ADD COLUMN Description TEXT AFTER City;
```

**Verify**:
```sql
DESC incident;
-- Should show Description column
```

### Step 2: Open in Browser

```
http://localhost/SOS-Emergency-System/
```

### Step 3: Test the Workflow

```
1. Click "SOS BUTTON" (red circle on index.php)
2. Grant location permission (or skip)
3. Select "Fire" from incident types
4. Click "Submit Report"
5. ✓ Incident appears on dashboard.php automatically
6. Click "👥 Team" to assign a rescue team
7. Click "🚑 Casualty" to record a casualty
```

---

## 📊 File Descriptions

### Frontend Pages

| File | Purpose | Key Features |
|------|---------|--------------|
| **index.php** | SOS Button Landing | Geolocation capture, emergency focus |
| **report.php** | Incident Type Selection | 5 preset buttons, optional description, voice input |
| **dashboard.php** | Incident Management | List view, stats, quick action links |
| **assign_team.php** | Team Assignment Form | Team list, duplicate check, status update |
| **add_casualty.php** | Casualty Management Form | Hospital dropdown, triage colors, sequence auto-calc |

### Backend API

| File | Endpoint | Purpose |
|------|----------|---------|
| **db.php** | (Connection file) | Database configuration & connection |
| **submit_incident.php** | POST /submit_incident.php | Create call + incident (unified) |
| **api_assign_team.php** | POST /api_assign_team.php | Assign team to incident |
| **api_add_casualty.php** | POST /api_add_casualty.php | Add casualty to incident |

### Styling & Database

| File | Purpose |
|------|---------|
| **style.css** | All color schemes, responsive design, badges |
| **MIGRATION.sql** | Add Description column to incident table |

---

## 🔧 Configuration

### Database Settings (db.php)

If your MySQL is different, edit:

```php
$servername = "127.0.0.1";  // MySQL host
$username = "root";          // MySQL user
$password = "";              // MySQL password (if any)
$dbname = "sos_audit_system";// Database name
$port = 3307;                // MySQL port
```

---

## 💾 Database Schema

### Updated incident table:

```sql
Table: incident
├── Incident_ID          INT (Primary Key, auto-increment)
├── Trigger_Call_ID      INT (Foreign Key → emergency_call)
├── Type                 ENUM (Fire, Flood, Accident, Earthquake, Other)
├── Severity             TINYINT (1-5, default=3)
├── City                 VARCHAR(100)
├── Description          TEXT (NEW - for "Other" incidents)
├── Reported_At          DATETIME (auto-timestamp)
└── Status               ENUM (Active, Controlled, Closed, default=Active)
```

All other tables unchanged (no data loss).

---

## ✅ Testing Checklist

- [ ] Database migration executed (Description column added)
- [ ] index.php loads without errors
- [ ] SOS button redirects to report.php with coordinates
- [ ] All 5 incident types clickable
- [ ] "Other" incident shows description textarea
- [ ] Form submits to API successfully
- [ ] Incident appears on dashboard.php
- [ ] Team assignment works
- [ ] Casualty recording works
- [ ] Browser console shows no errors (F12)

---

## 🧠 Workflow Summary

```
USER PERSPECTIVE            SYSTEM PERSPECTIVE
──────────────────          ──────────────────

Click SOS Button      →     index.php captures geolocation
                            Redirects to report.php

Select Incident Type  →     report.php receives selection
                            (optional: capture description)

Click Submit          →     AJAX POST to submit_incident.php

                            Backend:
                            1. INSERT emergency_call
                            2. GET LAST_INSERT_ID()
                            3. INSERT incident with call ID
                            4. Return JSON success

Auto-Redirect         →     dashboard.php displays new incident
                            Auto-refresh every 30 seconds

Assign Team/Add       →     Respective forms/APIs handle
Casualty              →     Team updates to 'Deployed'
                            Casualty sequence auto-calculated
```

---

## 🐛 Debugging

All PHP files have error reporting enabled:

```php
error_reporting(E_ALL);
ini_set('display_errors', 1);
```

**To see errors**:
1. Open browser DevTools (F12)
2. Check "Console" tab
3. Check "Network" tab for API responses
4. Check browser PHP error display

---

## 🔒 Security Features

✅ **Prepared Statements** - All SQL uses parameters (no injection risk)
✅ **Input Validation** - Server-side checks on all endpoints
✅ **Type Casting** - `intval()`, `floatval()`, `trim()` on all inputs
✅ **Error Handling** - Try-catch blocks, safe error messages
✅ **Standardized APIs** - JSON response format with status codes

---

## ⚡ Performance

- **Dashboard Auto-Refresh**: 30 seconds
- **Geolocation Timeout**: ~10 seconds (browser default)
- **Database Queries**: All indexed for speed

---

## 📝 Key API Endpoints

### POST /submit_incident.php

**Required Fields**:
```
latitude (float)    - Location latitude
longitude (float)   - Location longitude
type (string)       - Fire, Flood, Accident, Earthquake, Other
description (string) - Required only if type='Other'
```

**Response**:
```json
{
  "status": "success",
  "message": "Incident created successfully",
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

**Required Fields**:
```
incident_id (int) - Incident ID
team_id (int)     - Team ID
```

**Response**: "SUCCESS" or "ERROR: ..."

### POST /api_add_casualty.php

**Required Fields**:
```
incident_id (int)        - Incident ID
triage_color (string)    - Red, Yellow, Green, or Black
```

**Optional Fields**:
```
name (string)                  - Defaults to "Unknown"
age (int)                      - 0-120
admitted_hospital_id (int)     - Hospital ID
```

**Response**: "SUCCESS" or "ERROR: ..."

---

## 🗂️ What Was Removed

The following folders are now **DEPRECATED** and not used:

- `Backend.deprecated/` - Old API files (kept for reference only)
- `Fronted_.deprecated/` - Old HTML files (kept for reference only)

**These folders are NOT included in git** (see `.gitignore`)

---

## 🚀 Deployment Checklist

- [ ] Clone repository
- [ ] Run MIGRATION.sql in phpMyAdmin
- [ ] Verify database connection in db.php
- [ ] Open http://localhost/SOS-Emergency-System/ in browser
- [ ] Test full SOS workflow (5 steps above)
- [ ] Verify data in database
- [ ] Deploy to production (no changes needed for different servers, just update db.php)

---

## 💡 Tips & Best Practices

1. **Always use the dashboard action links** to access assign_team.php and add_casualty.php
   - This ensures pre-filled incident IDs

2. **Check browser console (F12)** if something doesn't work
   - Most issues show clear error messages

3. **Verify database connectivity** before testing
   - Run `SELECT 1;` in phpMyAdmin to confirm

4. **Use prepared statements** when adding new features
   - Never concatenate SQL strings directly

5. **Keep error reporting enabled** during development
   - Helps catch bugs early

6. **Auto-refresh works in dashboard** - just leave it open to see new incidents

---

## 🆘 Common Issues & Fixes

### "Database connection failed"
- **Cause**: MySQL not running or wrong credentials
- **Fix**: Verify MySQL is running, check db.php credentials

### Blank page loads
- **Cause**: PHP error, check browser console
- **Fix**: Press F12, check Console tab for errors

### Location not captured
- **Cause**: Browser denied geolocation or not supported
- **Fix**: Grant permission, or continue with lat=0, lng=0

### Form not submitting
- **Cause**: JavaScript error, missing required field
- **Fix**: Check browser console (F12) for errors

### "Incident not found" when assigning team
- **Cause**: Wrong incident_id parameter
- **Fix**: Use dashboard action links, not direct URL

---

## 📞 Support & Maintenance

- **Code is documented** - Each function has comments
- **All files are beginner-friendly** - No advanced patterns
- **Error messages are clear** - Easy to debug issues
- **Setup is minimal** - No third-party dependencies

---

## 🎉 You're Ready!

Your SOS Emergency System is **CLEAN, SIMPLE, and READY TO USE**.

Just:
1. Run the SQL migration
2. Visit index.php
3. Click the SOS button
4. Go! 🚨

---

**Happy Emergency Responding!**

Version: 1.0 (Final, Clean Edition)
Last Updated: March 19, 2026
