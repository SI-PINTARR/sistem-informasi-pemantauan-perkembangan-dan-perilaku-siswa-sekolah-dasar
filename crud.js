// CRUD data harian untuk Guru (menu Catat) + kelola kelas dan akun untuk Admin
var C={e:'kehadiran',rows:[],form:false,row:null};
var PK={kehadiran:'id_kehadiran',nilai:'id_nilai',tugas:'id_tugas',perilaku:'id_perilaku'};
var CF={
 kehadiran:{n:'Kehadiran',f:[['id_siswa','Siswa','siswa'],['tanggal','Tanggal','tgl'],['status_kehadiran','Status',['Hadir','Izin','Sakit','Alpa']],['keterangan','Keterangan','teks',1]],t:function(r){return r.status_kehadiran+' · '+tgl(r.tanggal)+(r.keterangan?' · '+r.keterangan:'')}},
 nilai:{n:'Nilai',f:[['id_siswa','Siswa','siswa'],['mata_pelajaran','Mata pelajaran','teks'],['semester','Semester',['Ganjil','Genap']],['nilai_tugas','Nilai tugas','angka'],['nilai_uts','Nilai UTS','angka'],['nilai_uas','Nilai UAS','angka']],t:function(r){return r.mata_pelajaran+' · '+r.semester+' · Hasil '+r.hasil_semester}},
 tugas:{n:'Tugas',f:[['id_siswa','Siswa','siswa'],['mata_pelajaran','Mata pelajaran','teks'],['judul_tugas','Judul tugas','teks'],['tanggal','Tanggal','tgl'],['status_pengumpulan','Status',['Sudah','Belum','Terlambat']],['nilai','Nilai','angka',1]],t:function(r){return r.judul_tugas+' · '+r.status_pengumpulan+' · '+tgl(r.tanggal)}},
 perilaku:{n:'Perilaku',f:[['id_siswa','Siswa','siswa'],['tanggal','Tanggal','tgl'],['jenis_perilaku','Jenis',['Positif','Negatif','Catatan']],['keterangan','Catatan','area']],t:function(r){return r.jenis_perilaku+' · '+tgl(r.tanggal)+' · '+r.keterangan}}
};
function cmuat(){return api('api/data.php?e='+C.e+'&aksi=list').then(function(d){C.rows=d.rows;render()}).catch(err)}
function segarkan(){if(S.peran=='Guru')api('api/beranda.php').then(function(d){S.D=d}).catch(function(){})}
var _go=go;go=function(t){_go(t);if(t=='catat'){C.form=false;C.row=null;cmuat()}};
function cForm(){var c=CF[C.e],r=C.row||{},sw=S.siswa||[];
 return '<div class="cd" id="cf"><h3 style="margin-bottom:8px">'+(C.row?'Ubah ':'Tambah ')+c.n.toLowerCase()+'</h3>'+c.f.map(function(f){var k=f[0],t=f[2],v=r[k]!=null?r[k]:(t=='tgl'?new Date().toISOString().slice(0,10):''),h='<div class="fl">'+f[1]+(f[3]?' (opsional)':'')+'</div>';
  if(t=='siswa')h+='<select id="cf_'+k+'"'+(C.row?' disabled':'')+'>'+sw.map(function(s){return '<option value="'+s.id_siswa+'"'+(s.id_siswa==v?' selected':'')+'>'+esc(s.nama_siswa)+'</option>'}).join('')+'</select>';
  else if(Array.isArray(t))h+='<select id="cf_'+k+'">'+t.map(function(o){return '<option'+(o==v?' selected':'')+'>'+o+'</option>'}).join('')+'</select>';
  else if(t=='area')h+='<textarea class="in ta" id="cf_'+k+'" maxlength="500">'+esc(v)+'</textarea>';
  else h+='<input class="in" id="cf_'+k+'" '+(t=='tgl'?'type="date"':t=='angka'?'type="number" min="0" max="100" step="0.01" inputmode="decimal"':'maxlength="100"')+' value="'+esc(v)+'">';
  return h}).join('')+'<div class="er" id="cf_e"></div><div class="ft2"><button class="bt2" data-c="batal">Batal</button><button class="bt1" data-c="simpan">Simpan</button></div></div>'}
function catat(){var c=CF[C.e];
 return '<div class="ch">'+Object.keys(CF).map(function(k){return '<button data-c="e" data-v="'+k+'" class="'+(C.e==k?'on':'')+'">'+CF[k].n+'</button>'}).join('')+'</div>'+
 '<button class="btn" data-c="new" style="margin:0 0 14px">+ Tambah '+c.n.toLowerCase()+'</button>'+(C.form?cForm():'')+
 (C.rows.length?C.rows.map(function(r,i){return '<div class="li"><div class="pa">'+esc(r.nama_siswa[0])+'</div><div class="t"><b>'+esc(r.nama_siswa)+'</b><span>'+esc(c.t(r))+'</span></div><button class="rb" data-c="edit" data-v="'+i+'" aria-label="Ubah">'+ic('edit')+'</button><button class="rb d" data-c="hapus" data-v="'+i+'" aria-label="Hapus">'+ic('trash')+'</button></div>'}).join(''):empty('Belum ada data '+c.n.toLowerCase()+'.'))}
function kList(){sheet('<h3>Kelola kelas</h3>'+(A.kelas.length?A.kelas.map(function(k){return '<div class="li"><div class="t"><b>Kelas '+esc(k.nama_kelas)+'</b><span>Tingkat '+k.tingkat+' · '+esc(k.tahun_ajaran)+' · '+(k.wali?esc(k.wali):'Belum ada wali')+'</span></div><button class="rb" data-m="ek" data-v="'+k.id_kelas+'" aria-label="Ubah">'+ic('edit')+'</button><button class="rb d" data-m="dk" data-v="'+k.id_kelas+'" aria-label="Hapus">'+ic('trash')+'</button></div>'}).join(''):'<p>Belum ada kelas.</p>')+'<button class="btn" data-m="nk" style="margin-top:4px">+ Tambah kelas</button>')}
function kForm(k){k=k||{};var g=A.guru||[];sheet('<h3>'+(k.id_kelas?'Ubah':'Tambah')+' kelas</h3><div class="fl">Nama kelas</div><input class="in" id="kk_n" maxlength="50" placeholder="Contoh: 4A" value="'+esc(k.nama_kelas||'')+'"><div class="fl">Tingkat</div><select id="kk_t">'+[1,2,3,4,5,6].map(function(n){return '<option'+(k.tingkat==n?' selected':'')+'>'+n+'</option>'}).join('')+'</select><div class="fl">Tahun ajaran</div><input class="in" id="kk_a" maxlength="9" placeholder="2026/2027" value="'+esc(k.tahun_ajaran||'')+'"><div class="fl">Wali kelas</div><select id="kk_g"><option value="">Belum ada</option>'+g.map(function(x){return '<option value="'+x.id_guru+'"'+(k.id_guru==x.id_guru?' selected':'')+'>'+esc(x.nama)+'</option>'}).join('')+'</select><div class="er" id="kk_e"></div><div class="ft2"><button class="bt2" data-m="kl">Kembali</button><button class="bt1" data-m="sk" data-v="'+(k.id_kelas||0)+'">Simpan</button></div>')}
document.addEventListener('click',function(e){var t=e.target.closest('[data-c]');if(!t)return;var m=t.dataset.c,v=t.dataset.v;
 if(m=='e'){C.e=v;C.form=false;C.row=null;C.rows=[];render();cmuat()}
 else if(m=='new'||m=='edit'){C.row=m=='edit'?C.rows[v]:null;C.form=true;render();$('cf').scrollIntoView({behavior:'smooth'})}
 else if(m=='batal'){C.form=false;C.row=null;render()}
 else if(m=='simpan'){var c=CF[C.e],d={},bad='';c.f.forEach(function(f){var x=$('cf_'+f[0]).value.trim();if(!x&&!f[3]&&!bad)bad=f[1]+' wajib diisi';d[f[0]]=x});
  if(bad){$('cf_e').textContent=bad;return}
  api('api/data.php?e='+C.e+'&aksi=simpan',{id:C.row?C.row[PK[C.e]]:0,v:d}).then(function(){toast(c.n+' tersimpan');C.form=false;C.row=null;segarkan();return cmuat()}).catch(function(x){var el=$('cf_e');if(el)el.textContent=x.message;else toast(x.message)})}
 else if(m=='hapus')sheet('<h3>Hapus data ini?</h3><p>Data yang dihapus tidak bisa dikembalikan.</p><div class="ft2"><button class="bt2" data-a="x">Batal</button><button class="bt1" data-c="hapus2" data-v="'+v+'">Ya, hapus</button></div>');
 else if(m=='hapus2'){closeSheet();api('api/data.php?e='+C.e+'&aksi=hapus',{id:C.rows[v][PK[C.e]]}).then(function(){toast('Data dihapus');segarkan();return cmuat()}).catch(err)}
});
document.addEventListener('click',function(e){var t=e.target.closest('[data-m]');if(!t)return;var m=t.dataset.m,v=t.dataset.v;
 if(m=='kl')am('kelas').then(function(d){A.kelas=d.kelas;kList()}).catch(err);
 else if(m=='nk'||m=='ek')am('guru').then(function(d){A.guru=d.guru;kForm(m=='ek'?A.kelas.filter(function(k){return k.id_kelas==v})[0]:null)}).catch(err);
 else if(m=='sk')am('kelas_simpan',{id:v,nama:val('kk_n'),tingkat:val('kk_t'),tahun:val('kk_a'),guru:val('kk_g')}).then(function(){toast('Kelas tersimpan');return am('kelas')}).then(function(d){A.kelas=d.kelas;kList();render()}).catch(function(x){$('kk_e').textContent=x.message});
 else if(m=='dk')konfirm('Hapus kelas ini?','Siswa di kelas ini tidak ikut terhapus, tetapi menjadi tanpa kelas.','Ya, hapus','dk2',v);
 else if(m=='dk2')am('kelas_hapus',{id:v}).then(function(){toast('Kelas dihapus');return am('kelas')}).then(function(d){A.kelas=d.kelas;kList();render()}).catch(err);
 else if(m=='ea'){var a=A.akun.filter(function(x){return x.id_pengguna==v})[0];sheet('<h3>Ubah akun</h3><div class="fl">Nama</div><input class="in" id="ea_n" value="'+esc(a.nama)+'"><div class="fl">Nama pengguna</div><input class="in" id="ea_u" value="'+esc(a.username)+'"><div class="er" id="ea_e"></div><div class="ft2"><button class="bt2" data-a="x">Batal</button><button class="bt1" data-m="sea" data-v="'+v+'">Simpan</button></div>')}
 else if(m=='sea')am('akun_ubah',{id:v,nama:val('ea_n'),username:val('ea_u')}).then(function(){closeSheet();toast('Akun diperbarui');atab('akun')}).catch(function(x){$('ea_e').textContent=x.message});
 else if(m=='da')konfirm('Hapus akun ini?','Akun dan data guru terkait ikut dihapus. Tindakan ini tidak bisa dibatalkan.','Ya, hapus','da2',v);
 else if(m=='da2'){closeSheet();am('akun_hapus',{id:v}).then(function(){toast('Akun dihapus');atab('akun')}).catch(err)}
});
