# CSV Import Format for Protector's Eye

This document defines the required CSV format for importing data into the Protector's Eye criminal database system.

## Criminals CSV Format

**File name:** `criminals.csv`

**Required columns:**
- `name` (required) - Full name of the criminal
- `age` (optional) - Age in years
- `gender` (optional) - male or female
- `address` (optional) - Full address
- `contact_number` (optional) - Phone number
- `date_of_birth` (optional) - Date in YYYY-MM-DD format

**Example:**
```csv
name,age,gender,address,contact_number,date_of_birth
John Doe,25,male,"123 Main St, City",555-0101,1998-05-15
Jane Smith,30,female,"456 Oak Ave, City",555-0102,1993-08-22
```

## Officers CSV Format

**File name:** `officers.csv`

**Required columns:**
- `name` (required) - Full name of the officer
- `badge_number` (required) - Unique badge number
- `department` (required) - Department name (Homicide, Narcotics, Traffic, Cyber Crime, Fraud, General)
- `rank` (required) - Officer rank (Constable, Head Constable, Assistant Sub Inspector, Sub Inspector, Inspector, Deputy Superintendent, Superintendent)
- `contact_number` (optional) - Phone number
- `email` (optional) - Email address
- `station` (optional) - Police station name

**Example:**
```csv
name,badge_number,department,rank,contact_number,email,station
John Smith,OFF001,Homicide,Inspector,555-0101,john.smith@police.com,Central Police Station
Sarah Johnson,OFF002,Narcotics,Sub Inspector,555-0102,sarah.johnson@police.com,East Police Station
```

## Crimes CSV Format

**File name:** `crimes.csv`

**Required columns:**
- `crime_type` (required) - Type of crime
- `description` (optional) - Detailed description
- `severity` (optional) - low, medium, or high (default: medium)

**Example:**
```csv
crime_type,description,severity
Theft,Petty theft and burglary,medium
Murder,First-degree murder,high
Rape,Sexual assault,high
```

## Court Cases CSV Format

**File name:** `court_cases.csv`

**Required columns:**
- `case_number` (required) - Unique case number
- `criminal_name` (optional) - Name of the criminal (must match existing criminal)
- `crime_type` (optional) - Type of crime (must match existing crime)
- `status` (optional) - pending or disposed (default: pending)
- `court_name` (optional) - Name of the court
- `judge_name` (optional) - Name of the judge
- `hearing_date` (optional) - Date in YYYY-MM-DD format
- `verdict` (optional) - Court verdict

**Example:**
```csv
case_number,criminal_name,crime_type,status,court_name,judge_name,hearing_date,verdict
CASE001,John Doe,Theft,disposed,District Court,Judge Smith,2023-06-15,Guilty
CASE002,Jane Smith,Murder,pending,High Court,Judge Johnson,2024-01-20,
```

## Import Instructions

1. **Prepare your CSV file** according to the format above
2. **Login as admin** to access the admin dashboard
3. **Go to the CSV Import tab** in the admin dashboard
4. **Select the data type** (criminals, officers, crimes, or court_cases)
5. **Upload your CSV file** using the file input
6. **Click Upload CSV** to start the import process

## Important Notes

- **File encoding:** Use UTF-8 encoding for special characters
- **Headers:** The first row must contain column headers exactly as specified
- **Required fields:** All required fields must be provided
- **Data validation:** The system will validate data before importing
- **Duplicate handling:** Duplicate records may cause import errors
- **Relationships:** For court cases, criminal names and crime types must match existing records
- **Date format:** Use YYYY-MM-DD format for all dates
- **File size:** Large files may take time to process

## Error Handling

If the import fails:
- Check the error messages for specific row issues
- Verify that all required fields are present
- Ensure data formats match the specifications
- Check for duplicate records
- Verify that referenced data (criminal names, crime types) exists in the database

## Sample Files

Sample CSV files are available in the `samples/` directory:
- `samples/criminals_sample.csv`
- `samples/officers_sample.csv`
- `samples/crimes_sample.csv`
- `samples/court_cases_sample.csv`
