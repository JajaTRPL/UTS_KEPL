<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">

  <div class="bg-white p-8 rounded-2xl shadow-lg w-full max-w-md">
    <h2 class="text-2xl font-semibold text-center text-gray-800 mb-6">Daftar Akun Baru</h2>

    <form id="registerForm" class="space-y-5">
      <div>
        <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
        <input type="text" id="name" name="name" placeholder="Masukkan nama" 
               class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-indigo-400 focus:outline-none" required>
      </div>

      <div>
        <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
        <input type="email" id="email" name="email" placeholder="Masukkan email"
               class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-indigo-400 focus:outline-none" required>
      </div>

      <div>
        <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Password</label>
        <input type="password" id="password" name="password" placeholder="Masukkan password"
               class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-indigo-400 focus:outline-none" required>
      </div>

      <button type="submit" 
              class="w-full bg-indigo-600 text-white font-semibold py-2 rounded-lg hover:bg-indigo-700 transition duration-200">
        Daftar
      </button>

      <p class="text-center text-sm text-gray-600 mt-4">
        Sudah punya akun? 
        <a href="/login" class="text-indigo-600 hover:underline">Masuk di sini</a>
      </p>
    </form>
  </div>

  <script>
  document.getElementById('registerForm').addEventListener('submit', async e => {
    e.preventDefault();
    try {
      const formData = Object.fromEntries(new FormData(e.target));
      const res = await axios.post('/api/register', formData);
      alert(res.data.message);
      window.location.href = '/login';
    } catch (err) {
      alert(err.response?.data?.message || 'Registrasi gagal!');
    }
  });
  </script>

</body>
</html>
