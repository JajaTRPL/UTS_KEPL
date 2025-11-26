<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Dashboard</title>
  <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans">

<div class="flex min-h-screen">

  <!-- ===== SIDEBAR ===== -->
  <aside id="sidebar" class="w-64 bg-gray-900 text-white flex flex-col transition-all duration-300">
    <div class="p-6 flex flex-col items-start">
      <h1 class="text-2xl font-bold mb-10">My Dashboard</h1>
      <nav class="flex flex-col w-full gap-2">
        <button onclick="location.reload()" 
                class="w-full text-left px-4 py-2 rounded bg-gray-700 hover:bg-gray-600 transition">
          Dashboard
        </button>
        <button onclick="logout()" 
                class="w-full text-left px-4 py-2 mt-6 rounded bg-red-600 hover:bg-red-700 transition">
          Logout
        </button>
      </nav>
    </div>
  </aside>

  <!-- ===== MAIN CONTENT ===== -->
  <main class="flex-1 p-8">

    <!-- Header -->
    <div class="flex justify-between items-center mb-8">
      <h1 class="text-3xl font-bold">Dashboard Overview</h1>
      <button onclick="toggleSidebar()" class="bg-gray-300 px-3 py-1 rounded hover:bg-gray-400 transition md:hidden">
        ☰
      </button>
    </div>

    <!-- GRID CARD -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

      <!-- Project Card -->
      <div class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition">
        <h2 class="text-xl font-semibold mb-4">Projects</h2>
        <div class="flex flex-col gap-2 mb-4">
          <input id="projectTitle" type="text" placeholder="Name" class="w-full border rounded p-2">
          <input id="projectDesc" type="text" placeholder="Description" class="w-full border rounded p-2">
          <button onclick="addProject()" 
                  class="bg-indigo-600 hover:bg-indigo-700 text-white py-2 rounded transition">
            + Add Project
          </button>
        </div>
        <div class="overflow-x-auto">
          <table class="w-full text-sm border border-gray-300" id="projectsTable">
            <thead class="bg-gray-100">
              <tr>
                <th class="border p-2">ID</th>
                <th class="border p-2">Name</th>
                <th class="border p-2">Desc</th>
                <th class="border p-2">Action</th>
              </tr>
            </thead>
            <tbody></tbody>
          </table>
        </div>
      </div>

      <!-- Task Card -->
      <div class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition">
        <h2 class="text-xl font-semibold mb-4">Tasks</h2>
        <div class="flex flex-col gap-2 mb-4">
          <input id="taskTitle" type="text" placeholder="Task Title" class="w-full border rounded p-2">
          <input id="taskDetails" type="text" placeholder="Task Description" class="w-full border rounded p-2">
          <select id="taskProject" class="w-full border rounded p-2">
            <option value="">-- Pilih Project --</option>
          </select>
          <button onclick="addTask()" 
                  class="bg-indigo-600 hover:bg-indigo-700 text-white py-2 rounded transition">
            + Add Task
          </button>
        </div>
        <div class="overflow-x-auto">
          <table id="tasksTable" class="w-full text-sm border border-gray-300">
            <thead class="bg-gray-100">
              <tr>
                <th class="border p-2">ID</th>
                <th class="border p-2">Title</th>
                <th class="border p-2">Desc</th>
                <th class="border p-2">Project</th>
                <th class="border p-2">Actions</th>
              </tr>
            </thead>
            <tbody></tbody>
          </table>
        </div>
      </div>

      <!-- Team Card -->
      <div class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition">
        <h2 class="text-xl font-semibold mb-4">Teams</h2>
        <div class="flex flex-col gap-2 mb-4">
          <input id="teamName" type="text" placeholder="Team Name" class="w-full border rounded p-2">
          <input id="teamDesc" type="text" placeholder="Description" class="w-full border rounded p-2">
          <button onclick="addTeam()" 
                  class="bg-indigo-600 hover:bg-indigo-700 text-white py-2 rounded transition">
            + Add Team
          </button>
        </div>
        <div class="overflow-x-auto">
          <table id="teamsTable" class="w-full text-sm border border-gray-300">
            <thead class="bg-gray-100">
              <tr>
                <th class="border p-2">ID</th>
                <th class="border p-2">Name</th>
                <th class="border p-2">Desc</th>
                <th class="border p-2">Actions</th>
              </tr>
            </thead>
            <tbody></tbody>
          </table>
        </div>
      </div>

    </div>

  </main>
</div>

<script>
/* ===== SIDEBAR TOGGLE ===== */
function toggleSidebar() {
  const sidebar = document.getElementById('sidebar');
  sidebar.classList.toggle('w-0');
  sidebar.classList.toggle('p-0');
}

/* ===== LOGOUT ===== */
const token = localStorage.getItem('token');
const headers = { Authorization: `Bearer ${token}`, 'Content-Type': 'application/json' };
function logout() {
  localStorage.removeItem('token');
  window.location.href = '/login';
}

/* ===== PROJECT CRUD ===== */
async function loadProjects() {
  const res = await axios.get('/api/projects', { headers });
  const tbody = document.querySelector('#projectsTable tbody');
  tbody.innerHTML = '';
  res.data.forEach(p => {
    tbody.innerHTML += `
      <tr>
        <td class="border p-2">${p.id}</td>
        <td class="border p-2"><input class="border p-1 w-full" value="${p.name}" id="projectName${p.id}"></td>
        <td class="border p-2"><input class="border p-1 w-full" value="${p.description || ''}" id="projectDesc${p.id}"></td>
        <td class="border p-2 flex gap-1">
          <button onclick="updateProject(${p.id})" class="bg-blue-500 text-white px-2 py-1 rounded">U</button>
          <button onclick="deleteProject(${p.id})" class="bg-red-500 text-white px-2 py-1 rounded">X</button>
        </td>
      </tr>`;
  });
}
async function addProject() {
  const name = projectTitle.value.trim();
  const description = projectDesc.value.trim();
  if (!name) return alert("Name wajib diisi");
  await axios.post('/api/projects', { name, description }, { headers });
  projectTitle.value = ""; projectDesc.value = "";
  loadProjects();
}
async function updateProject(id) {
  const name = document.getElementById(`projectName${id}`).value.trim();
  const description = document.getElementById(`projectDesc${id}`).value.trim();
  await axios.put(`/api/projects/${id}`, { name, description }, { headers });
  loadProjects();
}
async function deleteProject(id) {
  if (!confirm("Yakin ingin hapus?")) return;
  await axios.delete(`/api/projects/${id}`, { headers });
  loadProjects();
}

/* ===== TASK CRUD ===== */
async function loadTasks() {
  const res = await axios.get('/api/tasks', { headers });
  const tbody = document.querySelector('#tasksTable tbody');
  tbody.innerHTML = '';
  res.data.forEach(t => {
    tbody.innerHTML += `
      <tr>
        <td class="border p-2 text-center">${t.id}</td>
        <td class="border p-2"><input class="border p-1 w-full" value="${t.title}" id="taskTitle${t.id}"></td>
        <td class="border p-2"><input class="border p-1 w-full" value="${t.description || ''}" id="taskDetails${t.id}"></td>
        <td class="border p-2"><input class="border p-1 w-16 text-center" value="${t.project_id}" id="taskProject${t.id}"></td>
        <td class="border p-2 flex gap-1">
          <button onclick="updateTask(${t.id})" class="bg-blue-500 text-white px-2 py-1 rounded">U</button>
          <button onclick="deleteTask(${t.id})" class="bg-red-500 text-white px-2 py-1 rounded">X</button>
        </td>
      </tr>`;
  });
}
async function addTask() {
  const title = taskTitle.value.trim();
  const description = taskDetails.value.trim();
  const project_id = taskProject.value;
  if (!title || !project_id) return alert("Title & Project wajib diisi");
  await axios.post('/api/tasks', { title, description, project_id }, { headers });
  taskTitle.value=""; taskDetails.value=""; taskProject.value="";
  loadTasks();
}
async function updateTask(id) {
  const title = document.getElementById(`taskTitle${id}`).value.trim();
  const description = document.getElementById(`taskDetails${id}`).value.trim();
  const project_id = document.getElementById(`taskProject${id}`).value;
  await axios.put(`/api/tasks/${id}`, { title, description, project_id }, { headers });
  loadTasks();
}
async function deleteTask(id) {
  if (!confirm("Yakin ingin hapus?")) return;
  await axios.delete(`/api/tasks/${id}`, { headers });
  loadTasks();
}
async function loadProjectDropdown() {
  const res = await axios.get('/api/projects', { headers });
  taskProject.innerHTML = `<option value="">-- Pilih Project --</option>`;
  res.data.forEach(p => taskProject.innerHTML += `<option value="${p.id}">${p.name}</option>`);
}

/* ===== TEAM CRUD ===== */
async function loadTeams() {
  const res = await axios.get('/api/teams', { headers });
  const tbody = document.querySelector('#teamsTable tbody');
  tbody.innerHTML = '';
  res.data.forEach(t => {
    tbody.innerHTML += `
      <tr>
        <td class="border p-2">${t.id}</td>
        <td class="border p-2"><input class="border p-1 w-full" value="${t.name}" id="teamName${t.id}"></td>
        <td class="border p-2"><input class="border p-1 w-full" value="${t.description || ''}" id="teamDesc${t.id}"></td>
        <td class="border p-2 flex gap-1">
          <button onclick="updateTeam(${t.id})" class="bg-blue-500 text-white px-2 py-1 rounded">U</button>
          <button onclick="deleteTeam(${t.id})" class="bg-red-500 text-white px-2 py-1 rounded">X</button>
        </td>
      </tr>`;
  });
}
async function addTeam() {
  const name = teamName.value.trim();
  const description = teamDesc.value.trim();
  if (!name) return alert("Name wajib diisi");
  await axios.post('/api/teams', { name, description }, { headers });
  teamName.value=""; teamDesc.value="";
  loadTeams();
}
async function updateTeam(id) {
  const name = document.getElementById(`teamName${id}`).value.trim();
  const description = document.getElementById(`teamDesc${id}`).value.trim();
  await axios.put(`/api/teams/${id}`, { name, description }, { headers });
  loadTeams();
}
async function deleteTeam(id) {
  if (!confirm("Yakin ingin hapus?")) return;
  await axios.delete(`/api/teams/${id}`, { headers });
  loadTeams();
}

/* ===== INITIAL LOAD ===== */
loadProjects();
loadTasks();
loadTeams();
loadProjectDropdown();

</script>

</body>
</html>
