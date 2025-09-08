// Admin Dashboard JavaScript

// Load dashboard data on page load
document.addEventListener('DOMContentLoaded', function() {
    loadDashboardStats();
    loadCriminals();
    loadOfficers();
    loadCrimes();
    loadCases();
    loadUsers();
});

// Load dashboard statistics
function loadDashboardStats() {
    fetch('admin/get_stats.php')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                document.getElementById('criminalCount').textContent = data.stats.criminals;
                document.getElementById('officerCount').textContent = data.stats.officers;
                document.getElementById('crimeCount').textContent = data.stats.crimes;
                document.getElementById('caseCount').textContent = data.stats.cases;
            }
        })
        .catch(error => console.error('Error loading stats:', error));
}

// Criminal Management
function showAddCriminalForm() {
    document.getElementById('criminalForm').style.display = 'block';
}

function hideAddCriminalForm() {
    document.getElementById('criminalForm').style.display = 'none';
    document.getElementById('addCriminalForm').reset();
}

function loadCriminals() {
    fetch('admin/get_criminals.php')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                displayCriminals(data.criminals);
            }
        })
        .catch(error => console.error('Error loading criminals:', error));
}

function displayCriminals(criminals) {
    const container = document.getElementById('criminalsList');
    let html = '<table class="table"><thead><tr><th>Name</th><th>Age</th><th>Gender</th><th>Contact</th><th>Actions</th></tr></thead><tbody>';
    
    criminals.forEach(criminal => {
        html += `
            <tr>
                <td>${criminal.name}</td>
                <td>${criminal.age || 'N/A'}</td>
                <td>${criminal.gender || 'N/A'}</td>
                <td>${criminal.contact_number || 'N/A'}</td>
                <td>
                    <button class="btn btn-warning btn-sm" onclick="editCriminal(${criminal.id})">Edit</button>
                    <button class="btn btn-danger btn-sm" onclick="deleteCriminal(${criminal.id})">Delete</button>
                </td>
            </tr>
        `;
    });
    
    html += '</tbody></table>';
    container.innerHTML = html;
}

// Officer Management
function showAddOfficerForm() {
    document.getElementById('officerForm').style.display = 'block';
}

function hideAddOfficerForm() {
    document.getElementById('officerForm').style.display = 'none';
    document.getElementById('addOfficerForm').reset();
}

function loadOfficers() {
    fetch('admin/get_officers.php')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                displayOfficers(data.officers);
            }
        })
        .catch(error => console.error('Error loading officers:', error));
}

function displayOfficers(officers) {
    const container = document.getElementById('officersList');
    let html = '<table class="table"><thead><tr><th>Name</th><th>Badge</th><th>Department</th><th>Rank</th><th>Actions</th></tr></thead><tbody>';
    
    officers.forEach(officer => {
        html += `
            <tr>
                <td>${officer.name}</td>
                <td>${officer.badge_number}</td>
                <td>${officer.department}</td>
                <td>${officer.rank}</td>
                <td>
                    <button class="btn btn-warning btn-sm" onclick="editOfficer(${officer.id})">Edit</button>
                    <button class="btn btn-danger btn-sm" onclick="deleteOfficer(${officer.id})">Delete</button>
                </td>
            </tr>
        `;
    });
    
    html += '</tbody></table>';
    container.innerHTML = html;
}

// Crime Management
function showAddCrimeForm() {
    document.getElementById('crimeForm').style.display = 'block';
}

function hideAddCrimeForm() {
    document.getElementById('crimeForm').style.display = 'none';
    document.getElementById('addCrimeForm').reset();
}

function loadCrimes() {
    fetch('admin/get_crimes.php')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                displayCrimes(data.crimes);
            }
        })
        .catch(error => console.error('Error loading crimes:', error));
}

function displayCrimes(crimes) {
    const container = document.getElementById('crimesList');
    let html = '<table class="table"><thead><tr><th>Crime Type</th><th>Description</th><th>Severity</th><th>Actions</th></tr></thead><tbody>';
    
    crimes.forEach(crime => {
        html += `
            <tr>
                <td>${crime.crime_type}</td>
                <td>${crime.description || 'N/A'}</td>
                <td>${crime.severity}</td>
                <td>
                    <button class="btn btn-warning btn-sm" onclick="editCrime(${crime.id})">Edit</button>
                    <button class="btn btn-danger btn-sm" onclick="deleteCrime(${crime.id})">Delete</button>
                </td>
            </tr>
        `;
    });
    
    html += '</tbody></table>';
    container.innerHTML = html;
}

// Case Management
function showAddCaseForm() {
    document.getElementById('caseForm').style.display = 'block';
}

function hideAddCaseForm() {
    document.getElementById('caseForm').style.display = 'none';
    document.getElementById('addCaseForm').reset();
}

function loadCases() {
    fetch('admin/get_cases.php')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                displayCases(data.cases);
            }
        })
        .catch(error => console.error('Error loading cases:', error));
}

function displayCases(cases) {
    const container = document.getElementById('casesList');
    let html = '<table class="table"><thead><tr><th>Case Number</th><th>Status</th><th>Court</th><th>Judge</th><th>Actions</th></tr></thead><tbody>';
    
    cases.forEach(caseItem => {
        html += `
            <tr>
                <td>${caseItem.case_number}</td>
                <td>${caseItem.status}</td>
                <td>${caseItem.court_name || 'N/A'}</td>
                <td>${caseItem.judge_name || 'N/A'}</td>
                <td>
                    <button class="btn btn-warning btn-sm" onclick="editCase(${caseItem.id})">Edit</button>
                    <button class="btn btn-danger btn-sm" onclick="deleteCase(${caseItem.id})">Delete</button>
                </td>
            </tr>
        `;
    });
    
    html += '</tbody></table>';
    container.innerHTML = html;
}

// User Management
function showAddUserForm() {
    document.getElementById('userForm').style.display = 'block';
}

function hideAddUserForm() {
    document.getElementById('userForm').style.display = 'none';
    document.getElementById('addUserForm').reset();
}

function loadUsers() {
    fetch('admin/get_users.php')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                displayUsers(data.users);
            }
        })
        .catch(error => console.error('Error loading users:', error));
}

function displayUsers(users) {
    const container = document.getElementById('usersList');
    let html = '<table class="table"><thead><tr><th>Username</th><th>Email</th><th>Role</th><th>Last Login</th><th>Actions</th></tr></thead><tbody>';
    
    users.forEach(user => {
        html += `
            <tr>
                <td>${user.username}</td>
                <td>${user.email}</td>
                <td>${user.role}</td>
                <td>${user.last_login || 'Never'}</td>
                <td>
                    <button class="btn btn-warning btn-sm" onclick="editUser(${user.id})">Edit</button>
                    <button class="btn btn-danger btn-sm" onclick="deleteUser(${user.id})">Delete</button>
                </td>
            </tr>
        `;
    });
    
    html += '</tbody></table>';
    container.innerHTML = html;
}

// Form submissions
document.getElementById('addCriminalForm').addEventListener('submit', function(e) {
    e.preventDefault();
    submitForm('admin/add_criminal.php', new FormData(this), 'Criminal added successfully!');
});

document.getElementById('addOfficerForm').addEventListener('submit', function(e) {
    e.preventDefault();
    submitForm('admin/add_officer.php', new FormData(this), 'Officer added successfully!');
});

document.getElementById('addCrimeForm').addEventListener('submit', function(e) {
    e.preventDefault();
    submitForm('admin/add_crime.php', new FormData(this), 'Crime type added successfully!');
});

document.getElementById('addCaseForm').addEventListener('submit', function(e) {
    e.preventDefault();
    submitForm('admin/add_case.php', new FormData(this), 'Court case added successfully!');
});

document.getElementById('addUserForm').addEventListener('submit', function(e) {
    e.preventDefault();
    submitForm('admin/add_user.php', new FormData(this), 'User added successfully!');
});

document.getElementById('csvUploadForm').addEventListener('submit', function(e) {
    e.preventDefault();
    submitForm('admin/import_csv.php', new FormData(this), 'CSV imported successfully!');
});

function submitForm(url, formData, successMessage) {
    fetch(url, {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(successMessage);
            location.reload();
        } else {
            alert('Error: ' + data.message);
        }
    })
    .catch(error => {
        alert('Error: ' + error.message);
    });
}

// Delete functions
function deleteCriminal(id) {
    if (confirm('Are you sure you want to delete this criminal?')) {
        fetch(`admin/delete_criminal.php?id=${id}`, {method: 'POST'})
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    loadCriminals();
                    loadDashboardStats();
                } else {
                    alert('Error: ' + data.message);
                }
            });
    }
}

function deleteOfficer(id) {
    if (confirm('Are you sure you want to delete this officer?')) {
        fetch(`admin/delete_officer.php?id=${id}`, {method: 'POST'})
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    loadOfficers();
                    loadDashboardStats();
                } else {
                    alert('Error: ' + data.message);
                }
            });
    }
}

function deleteCrime(id) {
    if (confirm('Are you sure you want to delete this crime type?')) {
        fetch(`admin/delete_crime.php?id=${id}`, {method: 'POST'})
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    loadCrimes();
                    loadDashboardStats();
                } else {
                    alert('Error: ' + data.message);
                }
            });
    }
}

function deleteCase(id) {
    if (confirm('Are you sure you want to delete this court case?')) {
        fetch(`admin/delete_case.php?id=${id}`, {method: 'POST'})
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    loadCases();
                    loadDashboardStats();
                } else {
                    alert('Error: ' + data.message);
                }
            });
    }
}

function deleteUser(id) {
    if (confirm('Are you sure you want to delete this user?')) {
        fetch(`admin/delete_user.php?id=${id}`, {method: 'POST'})
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    loadUsers();
                } else {
                    alert('Error: ' + data.message);
                }
            });
    }
}
