<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Keuangan Harian</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Segoe UI', sans-serif;
}

body {
    background: linear-gradient(135deg, #eef2f7, #dce6f5);
    padding: 30px;
}

/* Container */
.container {
    max-width: 900px;
    margin: auto;
}

/* Header */
.header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
}

h1 {
    color: #1e3c72;
}

/* Button */
.btn {
    background: linear-gradient(135deg, #2a5298, #1e3c72);
    color: white;
    padding: 10px 15px;
    border-radius: 8px;
    text-decoration: none;
    transition: 0.3s;
}

.btn:hover {
    transform: scale(1.05);
}

/* Saldo Card (highlight) */
.saldo-card {
    background: linear-gradient(135deg, #28a745, #218838);
    color: white;
    padding: 25px;
    border-radius: 15px;
    text-align: center;
    margin-bottom: 25px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.2);
    animation: fadeIn 0.5s ease-in-out;
}

.saldo-card h2 {
    font-size: 18px;
    margin-bottom: 10px;
}

.saldo-card p {
    font-size: 28px;
    font-weight: bold;
}

/* Table Card */
.card {
    background: white;
    padding: 20px;
    border-radius: 15px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    animation: fadeIn 0.7s ease-in-out;
}

/* Table */
table {
    width: 100%;
    border-collapse: collapse;
    text-align: center;
}

th, td {
    padding: 12px;
}

th {
    background: #1e3c72;
    color: white;
}

tr:nth-child(even) {
    background: #f2f2f2;
}

.masuk {
    color: #28a745;
    font-weight: bold;
}

.keluar {
    color: #dc3545;
    font-weight: bold;
}

/* Animation */
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(15px);}
    to { opacity: 1; transform: translateY(0);}
}

/* Empty */
.empty {
    padding: 20px;
    color: #777;
}
</style>
</head>
<body>

<div class="container">

    <div class="header">
        <h1>Catatan Keuangan</h1>
        <a href="/transaksi/create" class="btn">+ Tambah</a>
    </div>

    <!-- Saldo Highlight -->
    <div class="saldo-card">
        <h2>Total Saldo</h2>
        <p>Rp {{ number_format($saldo, 0, ',', '.') }}</p>
    </div>

    <!-- Table -->
    <div class="card">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Keterangan</th>
                    <th>Jumlah</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transaksi as $i => $t)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $t->tanggal }}</td>
                    <td>{{ $t->keterangan }}</td>
                    <td class="{{ $t->jenis }}">
                        @if($t->jenis == 'masuk')
                            + Rp {{ number_format($t->jumlah, 0, ',', '.') }}
                        @else
                            - Rp {{ number_format($t->jumlah, 0, ',', '.') }}
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="empty">Belum ada data transaksi</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

</body>
</html>