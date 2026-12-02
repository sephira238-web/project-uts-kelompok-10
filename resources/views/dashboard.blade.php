<!DOCTYPE html>
<html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Penyewaan Baju Adat</title>
<style>*{margin:0;padding:0;box-sizing:border-box;font-family:Arial}body{background:#e8f0fe}.top{background:#f2f5fb;padding:15px 25px;display:flex;justify-content:space-between}.wrap{display:flex;gap:20px;padding:20px}.sidebar{background:#1d4e89;color:#fff;width:230px;border-radius:15px;padding:20px;height:fit-content}.sidebar a{color:#fff;text-decoration:none;display:block;padding:12px;border-radius:10px;cursor:pointer}.sidebar a.active{background:#2563eb}.main{flex:1;background:#fff;border-radius:15px;padding:25px}.cards{display:flex;gap:15px;margin:20px 0}.card{flex:1;padding:20px;border-radius:12px}.blue{background:#dbeafe}.green{background:#dcfce7}.purple{background:#ede9fe}.flex{display:flex;gap:20px}.json-box{flex:1;background:#111;color:#fff;padding:20px;border-radius:12px;font-size:13px}table{width:100%;border-collapse:collapse;margin-top:15px}th,td{padding:12px;border-bottom:1px solid #eee;text-align:left}input,select{padding:11px;width:100%;border:1px solid #ddd;border-radius:8px;margin:6px 0}.btn{background:#007bff;color:#fff;border:none;padding:12px 20px;border-radius:8px;cursor:pointer}.btn2{background:#22c55e}.btn3{background:#f59e0b}.btn4{background:#ef4444}.modal{display:none;position:fixed;inset:0;background:rgba(0,0,0,.5);justify-content:center;align-items:center}.modal>div{background:#fff;padding:25px;border-radius:15px;width:400px;max-width:90%}.page{display:none}.page.active{display:block}.badge{background:#dcfce7;padding:5px 10px;border-radius:20px;font-size:12px}</style>
</head><body>
<div class="top"><h1>👕 Penyewaan Baju Adat</h1><div>Admin</div></div>
<div class="wrap">
<div class="sidebar"><h2>BAJU ADAT<br>RENT</h2>
<a onclick="pindah('dashboard',this)" class="active">📊 Dashboard</a>
<a onclick="pindah('penyewaan',this)">👕 Penyewaan</a>
<a onclick="pindah('baju',this)">👗 Data Baju</a>
<a onclick="pindah('pelanggan',this)">👤 Pelanggan</a>
<a onclick="pindah('laporan',this)">📊 Laporan</a>
</div>

<div class="main">
<!-- DASHBOARD -->
<div id="page-dashboard" class="page active">
<div style="display:flex;justify-content:space-between"><div><h1>Dashboard Penyewaan</h1><p>Kelola penyewaan baju adat dengan mudah</p></div><button class="btn" onclick="bukaTambah()">+ Tambah Penyewaan</button></div>
<div class="cards"><div class="card blue">Total Penyewaan<br><b id="tot">3</b></div><div class="card green">Pendapatan<br><b id="totRp">Rp 450.000</b></div><div class="card purple">Baju Tersedia<br><b>18</b></div></div>
<div class="flex"><div style="flex:2"><input id="cari" onkeyup="tampil()" placeholder="Cari nama atau baju..."><h2>Data Penyewaan Terbaru</h2><table><thead><tr><th>Nama</th><th>Baju Adat</th><th>Tanggal</th><th>Harga</th><th>Status</th><th>Aksi</th></tr></thead><tbody id="tbody"></tbody></table><p id="pesan" style="color:blue;margin-top:10px"></p></div>
<div class="json-box"><b>📋 API JSON Data</b><pre id="json" style="white-space:pre-wrap;color:#a5f3fc">Loading...</pre><br>Endpoint: GET /api/rentals<br><button onclick="loadApi()" style="margin-top:10px;padding:8px">🔄 Refresh API</button></div></div>
</div>

<!-- PENYEWAAN -->
<div id="page-penyewaan" class="page"><h1>👕 Halaman Penyewaan</h1><p>Ini daftar semua penyewaan. Bisa tambah, edit, hapus di sini.</p><br><button class="btn" onclick="bukaTambah()">+ Tambah Penyewaan</button><br><br><div id="listPenyewaan"></div></div>
<!-- BAJU -->
<div id="page-baju" class="page"><h1>👗 Data Baju</h1><p>Klik Tambah Baju untuk tambah stok.</p><br><button class="btn btn2" onclick="tambahBaju()">+ Tambah Baju</button><ul id="listBaju" style="margin-top:15px;line-height:2"></ul></div>
<!-- PELANGGAN -->
<div id="page-pelanggan" class="page"><h1>👤 Pelanggan</h1><p>Daftar pelanggan dari data penyewaan.</p><br><div id="listPelanggan"></div></div>
<!-- LAPORAN -->
<div id="page-laporan" class="page"><h1>📊 Laporan</h1><p id="isiLaporan"></p></div>
</div></div>

<!-- MODAL TAMBAH / EDIT -->
<div id="modal" class="modal"><div><h2 id="judulModal">Tambah Penyewaan</h2><input id="fNama" placeholder="Nama - contoh: Nisa"><input id="fBaju" placeholder="Baju Adat - contoh: Baju Adat Bugis"><input id="fTanggal" type="date"><input id="fHarga" type="number" placeholder="Harga - contoh: 150000"><select id="fStatus"><option>Disewa</option><option>Dikembalikan</option><option>Terlambat</option></select><input type="hidden" id="fIndex"><div style="display:flex;gap:10px;margin-top:10px"><button class="btn btn2" onclick="simpan()">💾 Simpan</button><button class="btn btn4" onclick="tutupModal()">Batal</button></div></div></div>

<script>
let data = JSON.parse(localStorage.getItem('sewa')||'[{"nama":"Nisa","baju":"Baju Adat Bugis","tanggal":"2024-10-18","harga":150000,"status":"Disewa"},{"nama":"Andi","baju":"Baju Adat Makassar","tanggal":"2024-10-19","harga":120000,"status":"Disewa"},{"nama":"Sari","baju":"Baju Adat Toraja","tanggal":"2024-10-20","harga":180000,"status":"Disewa"}]');
let bajuList = ['Baju Adat Bugis - Rp 150.000','Baju Adat Makassar - Rp 120.000','Baju Adat Toraja - Rp 180.000'];
function save(){localStorage.setItem('sewa',JSON.stringify(data))}
function tampil(){
  let q=(document.getElementById('cari').value||'').toLowerCase();
  let html='';
  let total=0;
  data.forEach((d,i)=>{
    if(!d.nama.toLowerCase().includes(q) && !d.baju.toLowerCase().includes(q)) return;
    total+=d.harga;
    html+=`<tr><td>${d.nama}</td><td>${d.baju}</td><td>${d.tanggal}</td><td>Rp ${d.harga.toLocaleString('id-ID')}</td><td><span class="badge">${d.status}</span></td><td><button class="btn btn3" onclick="edit(${i})">✏️ Edit</button> <button class="btn btn4" onclick="hapus(${i})">🗑️ Hapus</button></td></tr>`;
  });
  document.getElementById('tbody').innerHTML=html;
  document.getElementById('tot').textContent=data.length;
  document.getElementById('totRp').textContent='Rp '+total.toLocaleString('id-ID');
  document.getElementById('listPenyewaan').innerHTML=data.map((d,i)=>`${i+1}. ${d.nama} - ${d.baju} - Rp ${d.harga} <button onclick="edit(${i})">Edit</button> <button onclick="hapus(${i})">Hapus</button>`).join('<br>');
  document.getElementById('listPelanggan').innerHTML=[...new Set(data.map(d=>d.nama))].map(n=>`👤 ${n}`).join('<br>');
  document.getElementById('listBaju').innerHTML=bajuList.map((b,i)=>`<li>${b} <button onclick="hapusBaju(${i})">Hapus</button></li>`).join('');
  document.getElementById('isiLaporan').innerHTML=`Total Penyewaan: ${data.length} <br> Total Pendapatan: Rp ${total.toLocaleString('id-ID')} <br> Pelanggan Terbanyak: ${data[0]?.nama||'-'}`;
}
function pindah(id,el){document.querySelectorAll('.page').forEach(p=>p.classList.remove('active'));document.getElementById('page-'+id).classList.add('active');document.querySelectorAll('.sidebar a').forEach(a=>a.classList.remove('active'));el.classList.add('active');tampil()}
function bukaTambah(){document.getElementById('judulModal').textContent='Tambah Penyewaan';document.getElementById('fNama').value='';document.getElementById('fBaju').value='';document.getElementById('fTanggal').value='';document.getElementById('fHarga').value='';document.getElementById('fIndex').value='-1';document.getElementById('modal').style.display='flex'}
function edit(i){let d=data[i];document.getElementById('judulModal').textContent='Edit Penyewaan - '+d.nama;document.getElementById('fNama').value=d.nama;document.getElementById('fBaju').value=d.baju;document.getElementById('fTanggal').value=d.tanggal;document.getElementById('fHarga').value=d.harga;document.getElementById('fStatus').value=d.status;document.getElementById('fIndex').value=i;document.getElementById('modal').style.display='flex'}
function simpan(){let idx=document.getElementById('fIndex').value;let obj={nama:document.getElementById('fNama').value,baju:document.getElementById('fBaju').value,tanggal:document.getElementById('fTanggal').value,harga:parseInt(document.getElementById('fHarga').value||0),status:document.getElementById('fStatus').value};if(!obj.nama||!obj.baju){alert('Isi nama dan baju dulu!');return}if(idx=='-1'){data.push(obj);document.getElementById('pesan').textContent='Berhasil tambah: '+obj.nama}else{data[idx]=obj;document.getElementById('pesan').textContent='Berhasil edit: '+obj.nama}save();tutupModal();tampil();loadApi()}
function hapus(i){if(confirm('Hapus '+data[i].nama+' ?')){data.splice(i,1);save();tampil();loadApi()}}
function tutupModal(){document.getElementById('modal').style.display='none'}
function tambahBaju(){let n=prompt('Nama Baju Baru:','Baju Adat Mandar - Rp 130.000');if(n){bajuList.push(n);tampil()}}
function hapusBaju(i){bajuList.splice(i,1);tampil()}
async function loadApi(){try{let r=await fetch('/api/rentals');let j=await r.json();document.getElementById('json').textContent=JSON.stringify(j,null,2)}catch(e){document.getElementById('json').textContent=JSON.stringify({status:'success',message:'Data penyewaan ditemukan',data:data},null,2)}}
tampil();loadApi();
</script></body></html>