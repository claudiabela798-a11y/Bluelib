<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Petugas</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
<style>
* {
    box-sizing: border-box;
}
    /* Wrapper khusus halaman ini */
    .center-page-wrapper {
        min-height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        background-color: #f9fafb;
        padding: 20px;
    }

    .container-box {
        max-width: 500px;
        width: 100%;
        background: white;
        border-radius: 16px;
        padding: 30px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        border: 3px solid #899ee2;
        animation: fadeInUp 0.6s ease-out;
    }

    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    h2 {
        text-align: center;
        color: #1e40af;
        font-weight: 700;
        font-size: 24px;
        margin-bottom: 30px;
        position: relative;
    }

    h2::after {
        content: '';
        position: absolute;
        bottom: -8px;
        left: 50%;
        transform: translateX(-50%);
        width: 60px;
        height: 4px;
        background: linear-gradient(90deg, #1e40af, #3b82f6);
        border-radius: 2px;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-group label {
        display: block;
        font-weight: 600;
        margin-bottom: 8px;
        font-size: 14px;
    }

    .form-group input {
        width: 100%;
        padding: 12px 16px;
        border: 2px solid #e5e7eb;
        border-radius: 10px;
        font-size: 14px;
        transition: 0.3s;
        outline: none;
    }

    .form-group input:focus {
        border-color: #1e40af;
        box-shadow: 0 0 8px rgba(30, 64, 175, 0.2);
    }

    .btn-group {
        display: flex;
        gap: 12px;
        justify-content: center;
        margin-top: 30px;
    }

    .btn {
        padding: 12px 24px;
        border: none;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
        min-width: 100px;
        transition: 0.3s;
    }

    .btn-primary {
        background: linear-gradient(135deg, #1e40af, #3b82f6);
        color: white;
    }

    .btn-primary:hover {
        transform: translateY(-2px);
    }

    .btn-secondary {
        background: #e5e7eb;
        color: #374151;
    }

    .btn-secondary:hover {
        background: #d1d5db;
        transform: translateY(-2px);
    }

    @media (max-width: 600px) {
        .btn-group {
            flex-direction: column;
        }
        .btn {
            width: 100%;
        }
    }
</style>

<div class="center-page-wrapper">
    <div class="container-box">

        <h2>👤 Tambah Petugas Perpustakaan</h2>

        @if($errors->any())
            <div style="background: #fef2f2; color: #dc2626; padding: 12px; border-radius: 8px; margin-bottom: 20px;">
                <ul style="margin: 0; padding-left: 20px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.petugas.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label>👤 Username</label>
                <input type="text" name="username" value="{{ old('username') }}" required>
            </div>

            <div class="form-group">
                <label>📧 Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required>
            </div>

            <div class="form-group">
                <label>🔒 Password</label>
                <input type="password" name="password" required>
            </div>

            <div class="btn-group">
                <button type="submit" class="btn btn-primary">💾 Simpan</button>
                <a href="{{ route('admin.users.list') }}" class="btn btn-secondary">❌ Batal</a>
            </div>
        </form>

    </div>
</div>

</body>
</html>