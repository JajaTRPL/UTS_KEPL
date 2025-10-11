<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .container { display: flex; gap: 50px; }
        .card { border: 1px solid #ccc; padding: 20px; width: 350px; border-radius: 8px; }
        input, button { margin: 5px 0; padding: 5px; width: 100%; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #ccc; padding: 5px; text-align: left; }
        button { cursor: pointer; }
    </style>
</head>
<body>
<h1>Dashboard</h1>
<button onclick="logout()">Logout</button>

<div class="container">
    <!-- ====== Project CRUD ====== -->
    <div class="card">
        <h3>Projects</h3>
        <input type="text" id="projectTitle" placeholder="Name">
        <input type="text" id="projectDesc" placeholder="Description">
        <button onclick="addProject()">Add Project</button>
        <table id="projectsTable">
            <thead>
                <tr><th>ID</th><th>Name</th><th>Description</th><th>Actions</th></tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>

    <!-- ====== Task CRUD ====== -->
<div class="card bg-white p-6 rounded-xl shadow-md mb-6">
  <h3 class="text-xl font-semibold text-gray-800 mb-4">Task Management</h3>

  <!-- Form Tambah Task -->
  <div class="flex flex-wrap gap-3 mb-4">
    <input type="text" id="taskTitle" placeholder="Task Title"
           class="flex-1 border rounded-lg p-2 focus:ring-2 focus:ring-indigo-400 focus:outline-none">
    
    <input type="text" id="taskDetails" placeholder="Task Description"
           class="flex-1 border rounded-lg p-2 focus:ring-2 focus:ring-indigo-400 focus:outline-none">

    <!-- Dropdown Project -->
    <select id="taskProject" 
            class="border rounded-lg p-2 focus:ring-2 focus:ring-indigo-400 focus:outline-none">
      <option value="">-- Pilih Project --</option>
    </select>

    <button onclick="addTask()" 
            class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition">
      + Add Task
    </button>
  </div>

    <!-- Tabel Task -->
    <table id="tasksTable" class="w-full border-collapse border border-gray-300 text-sm">
        <thead class="bg-gray-100">
        <tr>
            <th class="border p-2">ID</th>
            <th class="border p-2">Title</th>
            <th class="border p-2">Description</th>
            <th class="border p-2">Project ID</th>
            <th class="border p-2">Actions</th>
        </tr>
        </thead>
        <tbody></tbody>
    </table>
    </div>


    <!-- ====== Team CRUD ====== -->
    <div class="card">
        <h3>Teams</h3>
        <input type="text" id="teamName" placeholder="Name">
        <input type="text" id="teamDesc" placeholder="Description">
        <button onclick="addTeam()">Add Team</button>
        <table id="teamsTable">
            <thead>
                <tr><th>ID</th><th>Name</th><th>Description</th><th>Actions</th></tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>
</div>

<script>
const token = localStorage.getItem('token');
const headers = { Authorization: `Bearer ${token}`, 'Content-Type': 'application/json' };

// ===== Logout =====
function logout() {
    localStorage.removeItem('token');
    window.location.href = '/login';
}

// ====== PROJECT CRUD ======
async function loadProjects() {
    const res = await axios.get('/api/projects', { headers });
    const tbody = document.querySelector('#projectsTable tbody');
    tbody.innerHTML = '';
    res.data.forEach(p => {
        tbody.innerHTML += `
            <tr>
                <td>${p.id}</td>
                <td><input value="${p.name}" id="projectName${p.id}"></td>
                <td><input value="${p.description || ''}" id="projectDesc${p.id}"></td>
                <td>
                    <button onclick="updateProject(${p.id})">Update</button>
                    <button onclick="deleteProject(${p.id})">Delete</button>
                </td>
            </tr>
        `;
    });
}
async function addProject() {
    const name = document.getElementById('projectTitle').value.trim();
    const description = document.getElementById('projectDesc').value.trim();
    if(!name) { alert('Name wajib diisi'); return; }
    await axios.post('/api/projects', { name, description }, { headers });
    document.getElementById('projectTitle').value = '';
    document.getElementById('projectDesc').value = '';
    loadProjects();
}
async function updateProject(id) {
    const name = document.getElementById(`projectName${id}`).value.trim();
    const description = document.getElementById(`projectDesc${id}`).value.trim();
    await axios.put(`/api/projects/${id}`, { name, description }, { headers });
    loadProjects();
}
async function deleteProject(id) {
    if(confirm('Yakin ingin menghapus project ini?')) {
        await axios.delete(`/api/projects/${id}`, { headers });
        loadProjects();
    }
}

// ====== TASK CRUD ======

// 🔹 Muat semua task
async function loadTasks() {
  const res = await axios.get('/api/tasks', { headers });
  const tbody = document.querySelector('#tasksTable tbody');
  tbody.innerHTML = '';

  res.data.forEach(t => {
    tbody.innerHTML += `
      <tr class="border-b">
        <td class="p-2 text-center">${t.id}</td>
        <td class="p-2"><input value="${t.title}" id="taskTitle${t.id}" class="border rounded p-1 w-full"></td>
        <td class="p-2"><input value="${t.description || ''}" id="taskDetails${t.id}" class="border rounded p-1 w-full"></td>
        <td class="p-2 text-center"><input value="${t.project_id}" id="taskProject${t.id}" type="number" class="border rounded p-1 w-20 text-center"></td>
        <td class="p-2 flex gap-2 justify-center">
          <button onclick="updateTask(${t.id})" 
                  class="bg-blue-500 text-white px-3 py-1 rounded hover:bg-blue-600 transition">
            Update
          </button>
          <button onclick="deleteTask(${t.id})" 
                  class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600 transition">
            Delete
          </button>
        </td>
      </tr>
    `;
  });
}

// 🔹 Tambah task baru
async function addTask() {
  const title = document.getElementById('taskTitle').value.trim();
  const description = document.getElementById('taskDetails').value.trim();
  const project_id = document.getElementById('taskProject').value;

  if (!title || !project_id) {
    alert('⚠️ Title & Project wajib diisi!');
    return;
  }

  try {
    await axios.post('/api/tasks', { title, description, project_id }, { headers });
    alert('✅ Task berhasil ditambahkan!');
    document.getElementById('taskTitle').value = '';
    document.getElementById('taskDetails').value = '';
    document.getElementById('taskProject').value = '';
    loadTasks();
  } catch (err) {
    alert('❌ Gagal menambah task: ' + (err.response?.data?.message || 'Unknown error'));
    console.error(err);
  }
}

// 🔹 Update task
async function updateTask(id) {
  const title = document.getElementById(`taskTitle${id}`).value.trim();
  const description = document.getElementById(`taskDetails${id}`).value.trim();
  const project_id = document.getElementById(`taskProject${id}`).value;

  try {
    await axios.put(`/api/tasks/${id}`, { title, description, project_id }, { headers });
    alert('✅ Task berhasil diperbarui!');
    loadTasks();
  } catch (err) {
    alert('❌ Gagal memperbarui task!');
    console.error(err);
  }
}

// 🔹 Hapus task
async function deleteTask(id) {
  if (confirm('🗑️ Yakin ingin menghapus task ini?')) {
    try {
      await axios.delete(`/api/tasks/${id}`, { headers });
      alert('✅ Task berhasil dihapus!');
      loadTasks();
    } catch (err) {
      alert('❌ Gagal menghapus task!');
      console.error(err);
    }
  }
}

// 🔹 Muat daftar project untuk dropdown task
async function loadProjectDropdown() {
  try {
    const res = await axios.get('/api/projects', { headers });
    const select = document.getElementById('taskProject');
    select.innerHTML = '<option value="">-- Pilih Project --</option>';
    res.data.forEach(p => {
      select.innerHTML += `<option value="${p.id}">${p.name}</option>`;
    });
  } catch (err) {
    console.error('Gagal memuat projects ke dropdown:', err);
  }
}

// 🔹 Jalankan saat halaman siap
document.addEventListener('DOMContentLoaded', () => {
  loadProjects();         // untuk tabel Project
  loadTasks();
  loadTeams();
  loadProjectDropdown();  // untuk dropdown di Task
});

// ====== TEAM CRUD ======
async function loadTeams() {
    const res = await axios.get('/api/teams', { headers });
    const tbody = document.querySelector('#teamsTable tbody');
    tbody.innerHTML = '';
    res.data.forEach(t => {
        tbody.innerHTML += `
            <tr>
                <td>${t.id}</td>
                <td><input value="${t.name}" id="teamName${t.id}"></td>
                <td><input value="${t.description || ''}" id="teamDesc${t.id}"></td>
                <td>
                    <button onclick="updateTeam(${t.id})">Update</button>
                    <button onclick="deleteTeam(${t.id})">Delete</button>
                </td>
            </tr>
        `;
    });
}
async function addTeam() {
    const name = document.getElementById('teamName').value.trim();
    const description = document.getElementById('teamDesc').value.trim();
    if(!name) { alert('Name wajib diisi'); return; }
    await axios.post('/api/teams', { name, description }, { headers });
    document.getElementById('teamName').value = '';
    document.getElementById('teamDesc').value = '';
    loadTeams();
}
async function updateTeam(id) {
    const name = document.getElementById(`teamName${id}`).value.trim();
    const description = document.getElementById(`teamDesc${id}`).value.trim();
    await axios.put(`/api/teams/${id}`, { name, description }, { headers });
    loadTeams();
}
async function deleteTeam(id) {
    if(confirm('Yakin ingin menghapus team ini?')) {
        await axios.delete(`/api/teams/${id}`, { headers });
        loadTeams();
    }
}

// ===== Initial Load =====
loadProjects();
loadTasks();
loadTeams();
</script>
</body>
</html>
