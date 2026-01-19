<!DOCTYPE html>
<html lang="lt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Darbuotojų grafikų sistema</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f5f5;
        }
        
        header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px 0;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }
        
        .header-content {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        h1 {
            font-size: 24px;
        }
        
        .user-info {
            display: flex;
            align-items: center;
            gap: 20px;
        }
        
        .user-info span {
            font-size: 14px;
        }
        
        button {
            background: white;
            color: #667eea;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
            transition: transform 0.2s;
        }
        
        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
        }
        
        .container {
            max-width: 1200px;
            margin: 30px auto;
            padding: 0 20px;
        }
        
        .nav-tabs {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
            border-bottom: 2px solid #ddd;
        }
        
        .nav-tabs button {
            background: transparent;
            color: #666;
            border: none;
            padding: 10px 20px;
            font-size: 16px;
            border-bottom: 3px solid transparent;
            cursor: pointer;
        }
        
        .nav-tabs button.active {
            color: #667eea;
            border-bottom-color: #667eea;
        }
        
        .content {
            display: none;
        }
        
        .content.active {
            display: block;
        }
        
        .card {
            background: white;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }
        
        .card h2 {
            margin-bottom: 20px;
            color: #333;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
        }
        
        table th {
            background: #f9f9f9;
            padding: 12px;
            text-align: left;
            font-weight: bold;
            color: #555;
            border-bottom: 2px solid #ddd;
        }
        
        table td {
            padding: 12px;
            border-bottom: 1px solid #eee;
        }
        
        table tr:hover {
            background: #f9f9f9;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            color: #555;
            font-weight: 500;
        }
        
        input, select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
        }
        
        input:focus, select:focus {
            outline: none;
            border-color: #667eea;
        }
        
        .btn {
            background: #667eea;
            color: white;
            padding: 10px 20px;
            border-radius: 5px;
            border: none;
            cursor: pointer;
            font-weight: bold;
        }
        
        .btn:hover {
            background: #764ba2;
        }
        
        .btn-danger {
            background: #e74c3c;
        }
        
        .btn-danger:hover {
            background: #c0392b;
        }
        
        .error {
            color: #e74c3c;
            margin-top: 5px;
            font-size: 13px;
        }
        
        .success {
            background: #d4edda;
            color: #155724;
            padding: 12px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        
        .loading {
            text-align: center;
            padding: 20px;
            color: #666;
        }
    </style>
</head>
<body>
    <header>
        <div class="header-content">
            <h1>📅 Darbuotojų grafikų planavimas</h1>
            <div class="user-info">
                <span id="userName">Sveiki!</span>
                <button onclick="logout()">Atsijungti</button>
            </div>
        </div>
    </header>

    <div class="container">
        <div id="message"></div>

        <div class="nav-tabs">
            <button class="active" onclick="switchTab('schedule')">Mano grafikas</button>
            <button onclick="switchTab('employees')" id="employeesTab" style="display: none;">Darbuotojai</button>
            <button onclick="switchTab('schedules')" id="schedulesTab" style="display: none;">Visi grafikai</button>
            <button onclick="switchTab('create')" id="createTab" style="display: none;">Kurti grafiką</button>
        </div>

        <!-- Mano grafikas -->
        <div id="schedule" class="content active">
            <div class="card">
                <h2>Mano darbo grafikas</h2>
                <div id="myScheduleList" class="loading">Kraunasi...</div>
            </div>
        </div>

        <!-- Darbuotojai (tik admin) -->
        <div id="employees" class="content">
            <div class="card">
                <h2>Darbuotojų sąrašas</h2>
                <button class="btn" onclick="switchTab('addEmployee')" style="margin-bottom: 20px;">+ Pridėti darbuotoją</button>
                <div id="employeesList" class="loading">Kraunasi...</div>
            </div>
        </div>

        <!-- Visi grafikai (admin/manager) -->
        <div id="schedules" class="content">
            <div class="card">
                <h2>Visi grafikai</h2>
                <div id="schedulesList" class="loading">Kraunasi...</div>
            </div>
        </div>

        <!-- Kurti grafiką (admin/manager) -->
        <div id="create" class="content">
            <div class="card">
                <h2>Kurti naują grafiką</h2>
                <form id="createScheduleForm">
                    <div class="form-group">
                        <label for="employeeId">Darbuotojas:</label>
                        <select id="employeeId" required></select>
                        <div class="error" id="employeeIdError"></div>
                    </div>
                    
                    <div class="form-group">
                        <label for="scheduleDate">Data:</label>
                        <input type="date" id="scheduleDate" required>
                        <div class="error" id="scheduleDateError"></div>
                    </div>
                    
                    <div class="form-group">
                        <label for="startTime">Pradžia:</label>
                        <input type="time" id="startTime" required>
                        <div class="error" id="startTimeError"></div>
                    </div>
                    
                    <div class="form-group">
                        <label for="endTime">Pabaiga:</label>
                        <input type="time" id="endTime" required>
                        <div class="error" id="endTimeError"></div>
                    </div>
                    
                    <button type="submit" class="btn">Sukurti grafiką</button>
                </form>
            </div>
        </div>

        <!-- Pridėti darbuotoją (tik admin) -->
        <div id="addEmployee" class="content">
            <div class="card">
                <h2>Pridėti naują darbuotoją</h2>
                <form id="addEmployeeForm">
                    <div class="form-group">
                        <label for="empName">Vardas:</label>
                        <input type="text" id="empName" required>
                        <div class="error" id="empNameError"></div>
                    </div>
                    
                    <div class="form-group">
                        <label for="empEmail">El. paštas:</label>
                        <input type="email" id="empEmail" required>
                        <div class="error" id="empEmailError"></div>
                    </div>
                    
                    <div class="form-group">
                        <label for="empPassword">Slaptažodis:</label>
                        <input type="password" id="empPassword" required minlength="6">
                        <div class="error" id="empPasswordError"></div>
                    </div>
                    
                    <div class="form-group">
                        <label for="empRole">Rolė:</label>
                        <select id="empRole" required>
                            <option value="employee">Darbuotojas</option>
                            <option value="manager">Vadybininkas</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="empPosition">Pareigos:</label>
                        <input type="text" id="empPosition">
                    </div>
                    
                    <div class="form-group">
                        <label for="empDepartment">Padalinys:</label>
                        <input type="text" id="empDepartment">
                    </div>
                    
                    <button type="submit" class="btn">Pridėti darbuotoją</button>
                </form>
            </div>
        </div>
    </div>

    <script>
        let token = localStorage.getItem('token');
        let user = JSON.parse(localStorage.getItem('user'));

        if (!token || !user) {
            window.location.href = '/login';
        }

        document.getElementById('userName').innerText = `Sveiki, ${user.name}!`;

        // Nustatyti prieigą pagal rolę
        if (user.role === 'admin') {
            document.getElementById('employeesTab').style.display = 'block';
            document.getElementById('schedulesTab').style.display = 'block';
            document.getElementById('createTab').style.display = 'block';
        } else if (user.role === 'manager') {
            document.getElementById('schedulesTab').style.display = 'block';
            document.getElementById('createTab').style.display = 'block';
        }

        function switchTab(tabName) {
            document.querySelectorAll('.content').forEach(el => el.classList.remove('active'));
            document.querySelectorAll('.nav-tabs button').forEach(el => el.classList.remove('active'));
            
            document.getElementById(tabName).classList.add('active');
            event.target.classList.add('active');

            if (tabName === 'schedule') loadMySchedule();
            if (tabName === 'employees') loadEmployees();
            if (tabName === 'schedules') loadAllSchedules();
            if (tabName === 'create') loadEmployeesForSelect();
        }

        async function loadMySchedule() {
            try {
                const res = await fetch('/api/my-schedule', {
                    headers: { 'Authorization': 'Bearer ' + token, 'Accept': 'application/json' }
                });
                const schedules = await res.json();

                if (schedules.length === 0) {
                    document.getElementById('myScheduleList').innerHTML = '<p>Jums dar nėra priskirto grafiko.</p>';
                    return;
                }

                let html = '<table><thead><tr><th>Data</th><th>Pradžia</th><th>Pabaiga</th><th>Trukmė</th></tr></thead><tbody>';
                schedules.forEach(s => {
                    const duration = calculateDuration(s.start_time, s.end_time);
                    html += `<tr>
                        <td>${s.date}</td>
                        <td>${s.start_time}</td>
                        <td>${s.end_time}</td>
                        <td>${duration}h</td>
                    </tr>`;
                });
                html += '</tbody></table>';
                document.getElementById('myScheduleList').innerHTML = html;
            } catch (error) {
                console.error('Error:', error);
            }
        }

        async function loadEmployees() {
            try {
                const res = await fetch('/api/employees', {
                    headers: { 'Authorization': 'Bearer ' + token, 'Accept': 'application/json' }
                });
                const employees = await res.json();

                let html = '<table><thead><tr><th>Vardas</th><th>El. paštas</th><th>Pareigos</th><th>Padalinys</th><th>Rolė</th><th>Veiksmai</th></tr></thead><tbody>';
                employees.forEach(e => {
                    html += `<tr>
                        <td>${e.user.name}</td>
                        <td>${e.user.email}</td>
                        <td>${e.position || '-'}</td>
                        <td>${e.department || '-'}</td>
                        <td><span style="background: #667eea; color: white; padding: 3px 10px; border-radius: 3px; font-size: 12px;">${e.user.role}</span></td>
                        <td>
                            <button class="btn btn-danger" onclick="deleteEmployee(${e.id})" style="padding: 5px 10px; font-size: 12px;">Trinti</button>
                        </td>
                    </tr>`;
                });
                html += '</tbody></table>';
                document.getElementById('employeesList').innerHTML = html;
            } catch (error) {
                console.error('Error:', error);
            }
        }

        async function loadAllSchedules() {
            try {
                const res = await fetch('/api/schedules', {
                    headers: { 'Authorization': 'Bearer ' + token, 'Accept': 'application/json' }
                });
                const schedules = await res.json();

                let html = '<table><thead><tr><th>Darbuotojas</th><th>Data</th><th>Pradžia</th><th>Pabaiga</th><th>Trukmė</th><th>Veiksmai</th></tr></thead><tbody>';
                schedules.forEach(s => {
                    const duration = calculateDuration(s.start_time, s.end_time);
                    html += `<tr>
                        <td>${s.employee.user.name}</td>
                        <td>${s.date}</td>
                        <td>${s.start_time}</td>
                        <td>${s.end_time}</td>
                        <td>${duration}h</td>
                        <td>
                            <button class="btn" onclick="editSchedule(${s.id})" style="padding: 5px 10px; font-size: 12px; margin-right: 5px;">Redaguoti</button>
                            <button class="btn btn-danger" onclick="deleteSchedule(${s.id})" style="padding: 5px 10px; font-size: 12px;">Trinti</button>
                        </td>
                    </tr>`;
                });
                html += '</tbody></table>';
                document.getElementById('schedulesList').innerHTML = html;
            } catch (error) {
                console.error('Error:', error);
            }
        }

        async function loadEmployeesForSelect() {
            try {
                const res = await fetch('/api/employees', {
                    headers: { 'Authorization': 'Bearer ' + token, 'Accept': 'application/json' }
                });
                const employees = await res.json();

                const select = document.getElementById('employeeId');
                select.innerHTML = '';
                employees.forEach(e => {
                    const option = document.createElement('option');
                    option.value = e.id;
                    option.textContent = e.user.name;
                    select.appendChild(option);
                });
            } catch (error) {
                console.error('Error:', error);
            }
        }

        function calculateDuration(start, end) {
            const startTime = new Date(`2000-01-01 ${start}`);
            const endTime = new Date(`2000-01-01 ${end}`);
            const diff = (endTime - startTime) / (1000 * 60 * 60);
            return diff.toFixed(1);
        }

        document.getElementById('createScheduleForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            
            const data = {
                employee_id: document.getElementById('employeeId').value,
                date: document.getElementById('scheduleDate').value,
                start_time: document.getElementById('startTime').value,
                end_time: document.getElementById('endTime').value
            };

            try {
                const res = await fetch('/api/schedules', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Authorization': 'Bearer ' + token,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify(data)
                });

                const result = await res.json();

                if (res.ok) {
                    showMessage('✓ Grafikas sėkmingai sukurtas!', 'success');
                    document.getElementById('createScheduleForm').reset();
                    setTimeout(() => switchTab('schedules'), 1500);
                } else {
                    showMessage('Klaida kurant grafiką!', 'error');
                }
            } catch (error) {
                console.error('Error:', error);
                showMessage('Jungiantis įvyko klaida!', 'error');
            }
        });

        document.getElementById('addEmployeeForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            
            const data = {
                name: document.getElementById('empName').value,
                email: document.getElementById('empEmail').value,
                password: document.getElementById('empPassword').value,
                role: document.getElementById('empRole').value,
                position: document.getElementById('empPosition').value,
                department: document.getElementById('empDepartment').value
            };

            try {
                const res = await fetch('/api/employees', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Authorization': 'Bearer ' + token,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify(data)
                });

                const result = await res.json();

                if (res.ok) {
                    showMessage('✓ Darbuotojas sėkmingai pridėtas!', 'success');
                    document.getElementById('addEmployeeForm').reset();
                    setTimeout(() => switchTab('employees'), 1500);
                } else {
                    showMessage('Klaida pridedant darbuotoją!', 'error');
                }
            } catch (error) {
                console.error('Error:', error);
                showMessage('Jungiantis įvyko klaida!', 'error');
            }
        });

        async function deleteEmployee(id) {
            if (!confirm('Ar tikrai norite trinti šį darbuotoją?')) return;

            try {
                const res = await fetch(`/api/employees/${id}`, {
                    method: 'DELETE',
                    headers: { 'Authorization': 'Bearer ' + token, 'Accept': 'application/json' }
                });

                if (res.ok) {
                    showMessage('✓ Darbuotojas ištrintas!', 'success');
                    loadEmployees();
                }
            } catch (error) {
                console.error('Error:', error);
            }
        }

        async function deleteSchedule(id) {
            if (!confirm('Ar tikrai norite trinti šį grafiką?')) return;

            try {
                const res = await fetch(`/api/schedules/${id}`, {
                    method: 'DELETE',
                    headers: { 'Authorization': 'Bearer ' + token, 'Accept': 'application/json' }
                });

                if (res.ok) {
                    showMessage('✓ Grafikas ištrintas!', 'success');
                    loadAllSchedules();
                }
            } catch (error) {
                console.error('Error:', error);
            }
        }

        function showMessage(msg, type) {
            const messageDiv = document.getElementById('message');
            const className = type === 'success' ? 'success' : 'error';
            messageDiv.innerHTML = `<div class="${className}">${msg}</div>`;
            setTimeout(() => {
                messageDiv.innerHTML = '';
            }, 4000);
        }

        function logout() {
            fetch('/api/logout', {
                method: 'POST',
                headers: { 'Authorization': 'Bearer ' + token }
            }).then(() => {
                localStorage.removeItem('token');
                localStorage.removeItem('user');
                window.location.href = '/login';
            });
        }

        // Kraukti grafikus iš karto
        loadMySchedule();
    </script>
</body>
</html>
