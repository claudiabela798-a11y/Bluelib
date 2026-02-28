<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Profil | BlueLib</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Playfair+Display:wght@600;700&display=swap');
*{margin:0;padding:0;box-sizing:border-box;font-family:'Poppins',sans-serif}
body{background:radial-gradient(circle at 10% 90%, rgba(30, 58, 95, 0.1) 0%, transparent 40%),radial-gradient(circle at 90% 10%, rgba(100, 149, 237, 0.08) 0%, transparent 40%),linear-gradient(135deg, #f0f5fa 0%, #e8eef5 100%);min-height:100vh;background-attachment:fixed}
body::before{content:'';position:fixed;top:0;left:0;width:100%;height:100%;background-image:radial-gradient(circle, rgba(30, 58, 95, 0.03) 1px, transparent 1px);background-size:25px 25px;pointer-events:none;z-index:-1}
.container{max-width:900px;margin:0 auto;padding:30px 20px}
.header{display:flex;align-items:center;gap:15px;margin-bottom:25px}
.back-btn{display:flex;align-items:center;justify-content:center;width:45px;height:45px;background:linear-gradient(135deg, #1e3a5f 0%, #2c4a6b 100%);border-radius:12px;text-decoration:none;color:#fff;font-size:20px;box-shadow:0 4px 15px rgba(30, 58, 95, 0.3);transition:all 0.3s ease}
.back-btn:hover{transform:scale(1.1) rotate(-5deg);box-shadow:0 6px 20px rgba(30, 58, 95, 0.4)}
.header-title{font-size:24px;font-weight:700;color:#1e3a5f}
.profile-card{background:#fff;border-radius:24px;padding:40px 30px;box-shadow:0 20px 60px rgba(30, 58, 95, 0.12);text-align:center;position:relative;border:1px solid rgba(30, 58, 95, 0.08);margin-bottom:25px}
.edit-btn{position:absolute;top:20px;right:20px;padding:10px 20px;border-radius:10px;border:2px solid #1e3a5f;background:#fff;color:#1e3a5f;cursor:pointer;font-weight:600;font-size:13px;transition:all 0.3s ease;display:flex;align-items:center;gap:6px}
.edit-btn:hover{background:linear-gradient(135deg, #1e3a5f 0%, #2c4a6b 100%);color:#fff;transform:translateY(-2px)}
.avatar-container{position:relative;display:inline-block;margin-bottom:20px}
.avatar{width:130px;height:130px;border-radius:50%;background:linear-gradient(135deg, #e8eef5 0%, #f5f7fa 100%);margin:auto;display:flex;align-items:center;justify-content:center;font-size:55px;overflow:hidden;transition:all 0.3s ease;border:4px solid #1e3a5f;box-shadow:0 10px 30px rgba(30, 58, 95, 0.2)}
.avatar img{width:100%;height:100%;object-fit:cover}
.avatar.editable{cursor:pointer;border-color:#6495ed}
.avatar.editable::after{content:'\f030';font-family:'Font Awesome 6 Free';font-weight:900;position:absolute;bottom:5px;right:5px;background:#1e3a5f;color:#fff;width:35px;height:35px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:14px;border:3px solid #fff}
.avatar-placeholder{font-size:55px}
.profile-name{font-size:26px;font-weight:700;color:#1e3a5f;margin-bottom:5px}
.profile-role{color:#6495ed;font-size:14px;font-weight:600;background:linear-gradient(135deg, rgba(100, 149, 237, 0.15) 0%, rgba(30, 58, 95, 0.1) 100%);padding:8px 20px;border-radius:20px;display:inline-block;margin-bottom:25px}
.logout-btn{background:linear-gradient(135deg, #dc3545 0%, #c82333 100%);color:#fff;padding:12px 28px;border-radius:25px;border:none;cursor:pointer;font-weight:600;font-size:14px;transition:all 0.3s ease;box-shadow:0 5px 20px rgba(220, 53, 69, 0.3);display:inline-flex;align-items:center;gap:8px}
.logout-btn:hover{transform:translateY(-3px);box-shadow:0 8px 25px rgba(220, 53, 69, 0.4)}
input[type="file"]{display:none}
.info-card{background:#fff;border-radius:20px;padding:30px;box-shadow:0 15px 45px rgba(30, 58, 95, 0.1);margin-bottom:25px;border:1px solid rgba(30, 58, 95, 0.08)}
.info-header{display:flex;align-items:center;gap:12px;margin-bottom:25px;padding-bottom:15px;border-bottom:2px solid #f0f5fa}
.info-header i{font-size:22px;color:#1e3a5f}
.info-header h3{font-size:18px;font-weight:700;color:#1e3a5f}
.info-row{display:flex;margin-bottom:18px;align-items:center}
.info-row label{width:120px;font-weight:600;color:#666;font-size:14px}
.info-row input{flex:1;padding:14px 18px;border-radius:12px;border:2px solid #e8eef5;font-size:14px;color:#1e3a5f;font-weight:500;transition:all 0.3s ease;background:#f8fafc}
.info-row input:focus{outline:none;border-color:#1e3a5f;background:#fff;box-shadow:0 4px 15px rgba(30, 58, 95, 0.1)}
.info-row input[readonly]{background:#f5f7fa;cursor:not-allowed}
.bottom-box{display:grid;grid-template-columns:repeat(2,1fr);gap:20px}
.mini-card{background:#fff;border-radius:18px;padding:25px;display:flex;align-items:center;gap:18px;box-shadow:0 12px 35px rgba(30, 58, 95, 0.1);transition:all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);text-decoration:none;border:1px solid rgba(30, 58, 95, 0.08)}
.mini-card:hover{transform:translateY(-8px);box-shadow:0 20px 50px rgba(30, 58, 95, 0.2)}
.mini-card:first-child{background:linear-gradient(135deg, #1e3a5f 0%, #2c4a6b 100%);color:#fff}
.mini-card:last-child{background:linear-gradient(135deg, #ffc107 0%, #ff9800 100%);color:#fff}
.mini-icon{font-size:42px;opacity:0.9}
.mini-content strong{display:block;font-size:15px;margin-bottom:5px}
.mini-content span{font-size:24px;font-weight:700}
.success-message{position:fixed;top:20px;right:20px;background:linear-gradient(135deg, #28a745 0%, #20c997 100%);color:#fff;padding:15px 25px;border-radius:12px;box-shadow:0 10px 30px rgba(40, 167, 69, 0.3);z-index:1000;display:none;animation:slideIn 0.5s ease}
@keyframes slideIn{from{transform:translateX(100%);opacity:0}to{transform:translateX(0);opacity:1}}
@media (max-width:600px){.bottom-box{grid-template-columns:1fr}.profile-card{padding:30px 20px}.avatar{width:100px;height:100px;font-size:40px}.profile-name{font-size:22px}.info-row{flex-direction:column;align-items:flex-start;gap:8px}.info-row label{width:100%}.info-row input{width:100%}}
</style>
</head>
<body>
<div class="container">
    <div class="header">
        <a href="{{ url()->previous() }}" class="back-btn"><i class="fas fa-arrow-left"></i></a>
        <div class="header-title">Profil Saya</div>
    </div>
    <form id="profileForm" action="{{ route('profil.update') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <div class="profile-card">
        <button type="button" class="edit-btn" id="editBtn" onclick="toggleEdit()"><i class="fas fa-edit"></i> Edit</button>
        <div class="avatar-container">
            <div class="avatar" id="avatarBox">
                @if(auth()->user()->photo)
                    <img id="preview" src="{{ asset('storage/'.auth()->user()->photo) }}">
                @else
                    <span id="preview" class="avatar-placeholder">👤</span>
                @endif
            </div>
            <input type="file" name="photo" id="photo">
        </div>
        <h2 class="profile-name">{{ auth()->user()->username }}</h2>
        <div class="profile-role"><i class="fas fa-user-graduate"></i> Peminjam</div>
        <button type="button" class="logout-btn" onclick="logout()"><i class="fas fa-sign-out-alt"></i> Logout</button>
    </div>
    <div class="info-card">
        <div class="info-header"><i class="fas fa-id-card"></i><h3>Informasi Akun</h3></div>
        <div class="info-row">
            <label><i class="fas fa-user"></i> Username</label>
            <input type="text" name="username" id="username" value="{{ old('username', auth()->user()->username) }}" readonly>
        </div>
        <div class="info-row">
            <label><i class="fas fa-envelope"></i> Email</label>
            <input type="email" name="email" id="email" value="{{ old('email', auth()->user()->email) }}" readonly>
        </div>
        @if(auth()->user()->no_telp)
        <div class="info-row">
            <label><i class="fas fa-phone"></i> No. Telp</label>
            <input type="text" value="{{ auth()->user()->no_telp }}" readonly>
        </div>
        @endif
        @if(auth()->user()->alamat)
        <div class="info-row">
            <label><i class="fas fa-map-marker-alt"></i> Alamat</label>
            <input type="text" value="{{ auth()->user()->alamat }}" readonly>
        </div>
        @endif
    </div>
    </form>
    <div class="bottom-box">
    <a href="{{ route('riwayat', ['status' => 'dipinjam']) }}" class="mini-card">
        <div class="mini-icon">📖</div>
        <div class="mini-content"><span>{{ $dipinjam ?? 0 }}</span><strong>Sedang Dipinjam</strong></div>
    </a>
    <a href="{{ route('riwayat', ['status' => 'terlambat']) }}" class="mini-card">
        <div class="mini-icon">⚠️</div>
        <div class="mini-content"><span>Rp {{ number_format($denda ?? 0, 0, ',', '.') }}</span><strong>Total Denda</strong></div>
    </a>
</div>
</div>
</div>
@if(session('success'))
<div class="success-message" id="successMessage"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>
<script>const msg=document.getElementById('successMessage');msg.style.display='block';setTimeout(()=>{msg.style.display='none';},4000);</script>
@endif
<script>
let edit=false;
function toggleEdit(){
    const btn=document.getElementById('editBtn');
    const username=document.getElementById('username');
    const email=document.getElementById('email');
    const avatar=document.getElementById('avatarBox');
    if(!edit){
        username.removeAttribute('readonly');
        email.removeAttribute('readonly');
        avatar.classList.add('editable');
        avatar.onclick=()=>{document.getElementById('photo').click();};
        btn.innerHTML='<i class="fas fa-save"></i> Simpan';
        btn.style.background='linear-gradient(135deg, #28a745 0%, #20c997 100%)';
        btn.style.color='white';
        btn.style.borderColor='#28a745';
        edit=true;
    }else{
        btn.innerHTML='<i class="fas fa-spinner fa-spin"></i> Menyimpan...';
        document.getElementById('profileForm').submit();
    }
}
document.getElementById('photo').addEventListener('change',function(e){
    const file=e.target.files[0];
    if(!file)return;
    const reader=new FileReader();
    reader.onload=function(ev){
        const preview=document.getElementById('preview');
        if(preview.tagName==='IMG'){preview.src=ev.target.result;}
        else{preview.outerHTML=`<img id="preview" src="${ev.target.result}" style="width:100%;height:100%;object-fit:cover;">`;}
    }
    reader.readAsDataURL(file);
});
function logout(){
    Swal.fire({title:'Logout?',text:'Apakah kamu yakin ingin keluar?',icon:'warning',showCancelButton:true,confirmButtonColor:'#dc3545',cancelButtonColor:'#aaa',confirmButtonText:'Ya, Logout!',cancelButtonText:'Batal'}).then((result)=>{if(result.isConfirmed){const form=document.createElement('form');form.method='POST';form.action="{{ route('logout') }}";const csrf=document.createElement('input');csrf.type='hidden';csrf.name='_token';csrf.value="{{ csrf_token() }}";form.appendChild(csrf);document.body.appendChild(form);form.submit();}});
}
</script>
</body>
</html>