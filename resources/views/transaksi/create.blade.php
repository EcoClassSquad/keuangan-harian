<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Tambah Transaksi</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Segoe UI', sans-serif;
}

body {
    background: linear-gradient(135deg, #1e3c72, #2a5298);
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
}

/* Card */
.card {
    background: #fff;
    padding: 30px;
    width: 100%;
    max-width: 420px;
    border-radius: 16px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.2);
    animation: fadeIn 0.6s ease-in-out;
}

/* Animation */
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(20px);}
    to { opacity: 1; transform: translateY(0);}
}

h2 {
    text-align: center;
    margin-bottom: 20px;
    color: #1e3c72;
}

/* Input */
input, select {
    width: 100%;
    padding: 12px;
    margin: 8px 0;
    border-radius: 8px;
    border: 1px solid #ddd;
    transition: 0.3s;
}

input:focus, select:focus {
    border-color: #2a5298;
    outline: none;
    box-shadow: 0 0 5px rgba(42,82,152,0.3);
}

/* Button */
button {
    width: 100%;
    padding: 12px;
    margin-top: 10px;
    background: linear-gradient(135deg, #2a5298, #1e3c72);
    border: none;
    color: white;
    font-weight: bold;
    border-radius: 8px;
    cursor: pointer;
    transition: 0.3s;
}

button:hover {
    transform: scale(1.03);
    box-shadow: 0 5px 15px rgba(0,0,0,0.2);
}

/* Link */
.back {
    display: block;
    text-align: center;
    margin-top: 15px;
    color: #2a5298;
    text-decoration: none;
}

.back:hover {
    text-decoration: underline;
}

/* Alert */
.alert {
    padding: 10px;
    margin-bottom: 10px;
    border-radius: 6px;
    font-size: 14px;
}

.success {
    background: #d4edda;
    color: #155724;
}

.error {
    background: #f8d7da;
    color: #721c24;
}
</style>
</head>
<body>

<div class="card">
    <h2>Tambah Transaksi</h2>

    {{-- Success --}}
    @if(session('success'))
        <div class="alert success">{{ session('success') }}</div>
    @endif

    {{-- Error --}}
    @if($errors->any())
        <div class="alert error">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form action="{{ route('transaksi.store') }}" method="POST">
        @csrf

        <input type="date" name="tanggal" value="{{ old('tanggal') }}" required>

        <input type="text" name="keterangan" placeholder="Keterangan" value="{{ old('keterangan') }}" required>

        <input type="number" name="jumlah" placeholder="Jumlah" value="{{ old('jumlah') }}" required>

        <select name="jenis" required>
            <option value="">-- Pilih Jenis --</option>
            <option value="masuk" {{ old('jenis') == 'masuk' ? 'selected' : '' }}>Pemasukan</option>
            <option value="keluar" {{ old('jenis') == 'keluar' ? 'selected' : '' }}>Pengeluaran</option>
        </select>

        <button type="submit">💾 Simpan Transaksi</button>
    </form>

    <a href="/transaksi" class="back">← Kembali ke Dashboard</a>
</div>

</body>
</html>