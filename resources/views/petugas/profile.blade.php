<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Profil Petugas | BlueLib</title>
<style>
/* Global Styles */
body {
  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  margin: 0;
  padding: 0;
  background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 50%, #0f172a 100%);
  color: #ffffff;
  display: flex;
  justify-content: center;
  align-items: center;
  min-height: 100vh;
  overflow-x: hidden;
  position: relative;
}

body::before {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: radial-gradient(circle at 20% 80%, rgba(255, 255, 255, 0.1) 0%, transparent 50%),
              radial-gradient(circle at 80% 20%, rgba(255, 255, 255, 0.1) 0%, transparent 50%);
  animation: float 10s ease-in-out infinite alternate;
  z-index: -1;
}

@keyframes float {
  0% { transform: translateY(0px) rotate(0deg); }
  100% { transform: translateY(-20px) rotate(5deg); }
}

/* Profile Container */
.profile-container {
  position: relative;
  width: 100%;
  max-width: 500px;
  padding: 20px;
  box-sizing: border-box;
  z-index: 1;
}

/* Close Button dalam Card */
.close-card-btn {
  position: absolute;
  top: 20px;
  right: 20px;
  background: linear-gradient(135deg, #dc2626, #b91c1c);
  color: #ffffff;
  border: none;
  border-radius: 50%;
  width: 45px;
  height: 45px;
  display: flex;
  justify-content: center;
  align-items: center;
  font-size: 28px;
  cursor: pointer;
  transition: all 0.3s ease;
  text-decoration: none;
  font-weight: bold;
  padding: 0;
  line-height: 1;
  box-shadow: 0 4px 12px rgba(220, 38, 38, 0.4);
  z-index: 10;
}

.close-card-btn:hover {
  background: linear-gradient(135deg, #b91c1c, #991b1b);
  transform: scale(1.2) rotate(90deg);
  box-shadow: 0 6px 16px rgba(220, 38, 38, 0.6);
}

/* Profile Card */
.profile-card {
  background: rgba(255, 255, 255, 0.95);
  backdrop-filter: blur(20px);
  color: #1e3a8a;
  border-radius: 25px;
  box-shadow: 0 15px 40px rgba(0, 0, 0, 0.4), inset 0 1px 0 rgba(255, 255, 255, 0.6);
  padding: 40px;
  text-align: center;
  position: relative;
  animation: slideIn 0.8s ease-out;
  border: 1px solid rgba(255, 255, 255, 0.3);
}

@keyframes slideIn {
  from { opacity: 0; transform: translateY(50px) scale(0.9); }
  to { opacity: 1; transform: translateY(0) scale(1); }
}

/* Avatar */
.avatar-wrapper {
  position: relative;
  margin: 0 auto 25px;
  width: 140px;
  height: 140px;
  border-radius: 50%;
  overflow: hidden;
  border: 5px solid #1e3a8a;
  cursor: pointer;
  transition: all 0.4s ease;
  box-shadow: 0 8px 25px rgba(30, 58, 138, 0.3);
}

.avatar-wrapper img, .avatar-wrapper span {
  width: 100%;
  height: 100%;
  object-fit: cover;
  display: flex;
  justify-content: center;
  align-items: center;
  font-size: 70px;
  background: linear-gradient(135deg, #e2e8f0, #cbd5e1);
  color: #1e3a8a;
}

.avatar-wrapper.editable {
  box-shadow: 0 0 20px rgba(30, 58, 138, 0.6);
}

.avatar-wrapper.editable:hover {
  transform: scale(1.1) rotate(5deg);
  box-shadow: 0 10px 30px rgba(30, 58, 138, 0.5);
}

.avatar-wrapper::after {
  content: '📷';
  position: absolute;
  bottom: 10px;
  right: 10px;
  background: #1e3a8a;
  color: #ffffff;
  border-radius: 50%;
  width: 30px;
  height: 30px;
  display: flex;
  justify-content: center;
  align-items: center;
  font-size: 14px;
  opacity: 0;
  transition: opacity 0.3s ease;
}

.avatar-wrapper.editable::after {
  opacity: 1;
}

/* Username and Role */
.username {
  font-size: 32px;
  font-weight: bold;
  margin: 15px 0;
  color: #1e3a8a;
  text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

.role {
  font-size: 18px;
  color: #64748b;
  margin-bottom: 25px;
  font-style: italic;
}

/* Logout Button */
.logout-btn {
  background: linear-gradient(135deg, #dc2626, #b91c1c);
  color: #ffffff;
  border: none;
  border-radius: 30px;
  padding: 12px 25px;
  font-size: 16px;
  cursor: pointer;
  transition: all 0.4s ease;
  margin-bottom: 25px;
  box-shadow: 0 4px 15px rgba(220, 38, 38, 0.3);
  position: relative;
  overflow: hidden;
}

.logout-btn::before {
  content: '';
  position: absolute;
  top: 0;
  left: -100%;
  width: 100%;
  height: 100%;
  background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
  transition: left 0.5s ease;
}

.logout-btn:hover::before {
  left: 100%;
}

.logout-btn:hover {
  transform: translateY(-3px);
  box-shadow: 0 6px 20px rgba(220, 38, 38, 0.4);
}

/* Form Styles */
.info-group {
  margin-bottom: 25px;
  text-align: left;
  position: relative;
}

.info-group label {
  display: block;
  font-weight: bold;
  margin-bottom: 8px;
  color: #1e3a8a;
  font-size: 14px;
  text-transform: uppercase;
  letter-spacing: 1px;
}

.info-group input {
  width: 100%;
  padding: 15px 20px;
  border: 2px solid #e2e8f0;
  border-radius: 15px;
  font-size: 16px;
  transition: all 0.4s ease;
  box-sizing: border-box;
  background: rgba(255, 255, 255, 0.8);
}

.info-group input:focus {
  border-color: #1e3a8a;
  outline: none;
  box-shadow: 0 0 15px rgba(30, 58, 138, 0.3);
  transform: translateY(-2px);
}

.info-group input[readonly] {
  background: #f8fafc;
  cursor: not-allowed;
  box-shadow: inset 0 2px 4px rgba(0, 0, 0, 0.1);
}

/* Buttons */
.edit-btn {
  background: linear-gradient(135deg, #1e3a8a, #0f172a);
  color: #ffffff;
  border: none;
  border-radius: 30px;
  padding: 15px 30px;
  font-size: 16px;
  cursor: pointer;
  transition: all 0.4s ease;
  margin: 5px;
  box-shadow: 0 4px 15px rgba(30, 58, 138, 0.3);
  position: relative;
  overflow: hidden;
}

.edit-btn::before {
  content: '';
  position: absolute;
  top: 0;
  left: -100%;
  width: 100%;
  height: 100%;
  background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
  transition: left 0.5s ease;
}

.edit-btn:hover::before {
  left: 100%;
}

.edit-btn:hover {
  transform: translateY(-3px);
  box-shadow: 0 6px 20px rgba(30, 58, 138, 0.4);
}

#cancelBtn {
  background: linear-gradient(135deg, #6b7280, #4b5563);
}

#cancelBtn:hover {
  background: linear-gradient(135deg, #4b5563, #374151);
}

/* Responsive */
@media (max-width: 480px) {
  .profile-container {
    padding: 10px;
  }
  .profile-card {
    padding: 25px;
  }
  .avatar-wrapper {
    width: 120px;
    height: 120px;
  }
  .username {
    font-size: 28px;
  }
  .role {
    font-size: 16px;
  }
}
</style>
</head>
<body>
<div class="profile-container">
  <!-- PROFILE CARD -->
  <div class="profile-card">
    <!-- CLOSE BUTTON X di pojok kanan atas -->
    <a href="{{ url()->previous() }}" class="close-card-btn" title="Kembali">✕</a>

    <!-- Feedback untuk sukses/error -->
    @if(session('success'))
        <div style="color: #22c55e; margin-bottom: 15px; font-weight: bold; background: rgba(34,197,94,0.1); padding: 12px 15px; border-radius: 10px; border-left: 4px solid #22c55e;">
            ✓ {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div style="color: #ef4444; margin-bottom: 15px; font-weight: bold; background: rgba(239,68,68,0.1); padding: 12px 15px; border-radius: 10px; border-left: 4px solid #ef4444;">
            ✗ {{ session('error') }}
        </div>
    @endif
    @if($errors->any())
        <div style="color: #ef4444; margin-bottom: 15px; background: rgba(239,68,68,0.1); padding: 12px 15px; border-radius: 10px; border-left: 4px solid #ef4444;">
            <ul style="margin: 0; padding-left: 20px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="avatar-wrapper" id="avatarBox">
      @if(auth()->user()->photo)
        <img id="preview" src="{{ asset('storage/'.auth()->user()->photo) }}?v={{ md5(auth()->user()->photo) }}" alt="Avatar" style="max-width: 100%;">
      @else
        <span id="preview">👤</span>
      @endif
    </div>

    <h2 class="username">{{ auth()->user()->username }}</h2>
    <p class="role">Petugas Perpustakaan</p>

    <!-- LOGOUT BUTTON DI BAWAH ROLE -->
    <button type="button" class="logout-btn" onclick="logout()">Logout</button>

    <!-- FORM PROFILE -->
    <form id="profileForm" action="{{ url('/' . request()->segment(1) . '/profile/update') }}" method="POST" enctype="multipart/form-data">
      @csrf
      @method('PUT')

      <!-- FILE INPUT HARUS DALAM FORM -->
      <input type="file" name="photo" id="photo" hidden accept="image/*">

      <div class="info-group">
        <label>Username</label>
        <input type="text" name="username" value="{{ auth()->user()->username }}" readonly>
      </div>

      <div class="info-group">
        <label>Email</label>
        <input type="email" name="email" value="{{ auth()->user()->email }}" readonly>
      </div>

      <div class="info-group">
        <label>Password <small style="color: #999; font-size: 12px;">(biarkan kosong jika tidak ingin ganti)</small></label>
        <input type="password" name="password" placeholder="Masukkan password baru" readonly>
      </div>

      <!-- BUTTON EDIT DAN BATAL -->
      <div style="margin-top:25px;">
        <button type="button" class="edit-btn" id="editBtn" onclick="toggleEdit()">Edit Profil</button>
        <button type="button" class="edit-btn" id="cancelBtn" onclick="cancelEdit()" style="display:none;">Batal</button>
      </div>
    </form>
  </div>
</div>

<script>
let edit = false;
let originalData = {};

function toggleEdit() {
  const btn = document.getElementById('editBtn');
  const cancelBtn = document.getElementById('cancelBtn');
  const username = document.querySelector('input[name="username"]');
  const email = document.querySelector('input[name="email"]');
  const password = document.querySelector('input[name="password"]');
  const avatar = document.getElementById('avatarBox');

  if (!edit) {
    // Simpan nilai asli untuk batal
    originalData = {
      username: username.value,
      email: email.value,
      password: password.value
    };

    // Aktifkan input
    username.removeAttribute('readonly');
    email.removeAttribute('readonly');
    password.removeAttribute('readonly');

    avatar.classList.add('editable');
    avatar.onclick = () => document.getElementById('photo').click();

    btn.innerText = 'Simpan Perubahan';
    cancelBtn.style.display = 'inline-block';
    edit = true;
  } else {
    // Validasi: minimal ada satu field yang berubah
    let hasChanges = false;
    
    // Cek apakah ada perubahan
    if (username.value !== originalData.username || 
        email.value !== originalData.email || 
        password.value !== '' ||
        document.getElementById('photo').files.length > 0) {
      hasChanges = true;
    }
    
    if (!hasChanges) {
      alert('Tidak ada perubahan untuk disimpan');
      return;
    }

    // Debug: Log file info
    const photoInput = document.getElementById('photo');
    console.log('Files selected:', photoInput.files.length);
    if (photoInput.files.length > 0) {
      console.log('Photo filename:', photoInput.files[0].name);
      console.log('Photo size:', photoInput.files[0].size);
      console.log('Photo type:', photoInput.files[0].type);
    }

    // Submit form
    document.getElementById('profileForm').submit();

    // Reset tombol
    btn.innerText = 'Edit Profil';
    cancelBtn.style.display = 'none';
    edit = false;
  }
}

function cancelEdit() {
  const btn = document.getElementById('editBtn');
  const cancelBtn = document.getElementById('cancelBtn');
  const username = document.querySelector('input[name="username"]');
  const email = document.querySelector('input[name="email"]');
  const password = document.querySelector('input[name="password"]');
  const avatar = document.getElementById('avatarBox');

  // Kembalikan nilai lama
  username.value = originalData.username;
  email.value = originalData.email;
  password.value = ''; // Clear password field

  // Kembalikan readonly
  username.setAttribute('readonly', true);
  email.setAttribute('readonly', true);
  password.setAttribute('readonly', true);

  avatar.classList.remove('editable');
  avatar.onclick = null;

  btn.innerText = 'Edit Profil';
  cancelBtn.style.display = 'none';
  edit = false;
}

// Preview foto sebelum upload
document.getElementById('photo').addEventListener('change', e => {
  const file = e.target.files[0];
  if (!file) return;
  
  // Validasi ukuran file
  if (file.size > 2048 * 1024) {
    alert('File terlalu besar! Maksimal 2MB.');
    document.getElementById('photo').value = '';
    return;
  }
  
  // Validasi tipe file
  const validTypes = ['image/jpeg', 'image/png', 'image/gif'];
  if (!validTypes.includes(file.type)) {
    alert('Tipe file tidak valid! Gunakan JPG, PNG, atau GIF.');
    document.getElementById('photo').value = '';
    return;
  }
  
  const reader = new FileReader();
  reader.onload = ev => {
    const imgElement = document.getElementById('preview');
    if (imgElement.tagName === 'IMG') {
      imgElement.src = ev.target.result;
      imgElement.style.maxWidth = '100%';
    } else {
      // Jika element adalah span, replace dengan img
      const newImg = document.createElement('img');
      newImg.id = 'preview';
      newImg.src = ev.target.result;
      newImg.alt = 'Avatar';
      newImg.style.maxWidth = '100%';
      imgElement.replaceWith(newImg);
    }
  }
  reader.readAsDataURL(file);
});

// Logout
function logout() {
  const form = document.createElement('form');
  form.method = 'POST';
  form.action = "{{ route('logout') }}";

  const csrf = document.createElement('input');
  csrf.type = 'hidden';
  csrf.name = '_token';
  csrf.value = "{{ csrf_token() }}";

  form.appendChild(csrf);
  document.body.appendChild(form);
  form.submit();
}
</script>
</body>
</html>