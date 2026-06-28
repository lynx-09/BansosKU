<html>
    <head>
        <title>Daftar Penerima Bansos</title>
        <script src="https://cdn.tailwindcss.com"></script>
        <link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons">
    </head>
    <body class="bg-gray-300">
        <div class="bg-gray-800 justify-between items-center flex">
            <div>
                <h1 class=" text-white text-2xl p-4 font-bold m-5 text-center">BansosKU</h1>
            </div>
            <form action="{{route('logout')}}" method="post">
                @csrf
                <button type="submit" class="text-red-500 hover:text-red-800 font-medium m-5 flex items-center transition">
                    <span class="material-icons text-base">logout</span>    
                    Logout
                </button>
            </form>
        </div>
        <div class="bg-gray-300 p-2">
            <h2 class="text-center text-2xl font-bold my-4">Daftar Penerima Bansos Kecamatan Argatha</h2>

            <div class="flex mb-5 gap-2">
            <button onclick="toggle_modal()" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">+ Tambah Data</button>
            <a href="{{route('penerimabansoss.pdf')}}" class="bg-red-500 hover:bg-red-700 flex gap-1 items-center text-white font-bold py-2 px-4 rounded">
                <span class="material-icons text-sm">picture_as_pdf</span>
                Cetak Laporan
            </a>
            </div>

            <table class="table-auto border-collapse border border-slate-400 w-full mt-4">
             <thead>
                    <tr class="bg-gray-400">
                        <th class="border border-slate-800 p-2">Nama</th>
                        <th class="border border-slate-800 p-2">Alamat</th>
                        <th class="border border-slate-800 p-2">Jenis Bansos</th>
                        <th class="border border-slate-800 p-2">Nilai</th>
                        <th class="border border-slate-800 p-2">Keterangan</th>
                        <th class="border border-slate-800 p-2">Aksi</th>
                    </tr>
            </thead>
            <tbody>
                @foreach ($penerimabansoss as $p)
                    <tr class="bg-gray-300">
                        <td class="border border-slate-800 p-2">{{ $p->nama_warga }}</td>
                        <td class="border border-slate-800 p-2">{{ $p->alamat }}</td>
                        <td class="border border-slate-800 p-2">{{ $p->jenis_bansos }}</td>
                        <td class="border border-slate-800 p-2">Rp {{ number_format($p->nilai, 0, ',', '.') }}</td>
                        <td class="border border-slate-800 p-2">{{ $p->keterangan }}</td>
                        <td class="border border-slate-800 p-2">
                            <div class="flex items-center justify-center gap-4">
                                <button onclick="toggle_edit({{ $p }})" class="text-green-500 hover:text-green-700 font-medium">
                                    <span class="material-icons">edit</span>
                                </button>
                                <button onclick="if(confirm('Apakah Anda yakin ingin menghapus data ini?')) { document.getElementById('form-delete-{{ $p->id }}').submit(); }" class="text-red-500 hover:text-red-700 font-medium">
                                    <span class="material-icons">delete</span>
                                </button>
                                <form action="{{ route('penerimabansoss.destroy', $p->id) }}" method="POST" id="form-delete-{{ $p->id }}" class="hidden">
                                    @csrf
                                    @method('DELETE')
                                </form> 
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
            </table>

            {{-- Modal Tambah Data Penerima Bansos --}}
            <div id="modal-tambah-data" class="fixed inset-0 z-50 hidden items-center justify-center bg-black bg-opacity-50">
                <div class="w-full max-w-md rounded-lg bg-white p-6 shadow-lg">
                    <h2 class="text-xl font-bold mb-4 text-center">Tambah Data Penerima Bansos</h2>
                    <form action="{{ route('penerimabansoss.store') }}" method="POST">
                        @csrf
                       
                            <label for="nama_warga" class="block text-gray-700 font-bold mb-2">Nama:</label>
                            <input type="text" name="nama_warga" class="border border-gray-300 p-2 w-full rounded" required>
                        
                       
                            <label for="alamat" class="block text-gray-700 font-bold mb-2">Alamat:</label>
                            <input type="text" name="alamat" class="border border-gray-300 p-2 w-full rounded" required>
                        
                       
                            <label for="jenis_bansos" class="block text-gray-700 font-bold mb-2">Jenis Bansos:</label>
                            <input type="text" name="jenis_bansos" class="border border-gray-300 p-2 w-full rounded" required>
                        
                       
                            <label for="nilai" class="block text-gray-700 font-bold mb-2">Nilai:</label>
                            <input type="number" name="nilai" class="border border-gray-300 p-2 w-full rounded" required>

                            <label for="keterangan" class="block text-gray-700 font-bold mb-2">Keterangan:</label>
                            <textarea name="keterangan" class="border border-gray-300 p-2 w-full rounded" required></textarea>
                            
                            <div class="flex justify-end mt-4">
                                <button type="button" onclick="toggle_modal()" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded mr-2">Batal</button>
                                <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Simpan</button>
                            </div>
                    </form>
                </div>
            </div>

            {{-- Modal Edit Data Penerima Bansos --}}
            <div id="modal-edit-data" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden">
                <div class="bg-white shadow-lg p-6 rounded-lg w-96">
                    <h2 class="text-xl font-bold mb-4 text-center">Edit Data Penerima Bansos</h2>
                    <form id="form-edit" method="POST">
                        @csrf
                        @method('PUT')

                            <label for="nama_warga" class="block text-gray-700 font-bold mb-2">Nama:</label>
                            <input type="text" name="nama_warga" id="edit_nama_warga" class="border border-gray-300 p-2 w-full rounded" required>
                       
                            <label for="alamat" class="block text-gray-700 font-bold mb-2">Alamat:</label>
                            <input type="text" name="alamat" id="edit_alamat" class="border border-gray-300 p-2 w-full rounded" required>
                       
                            <label for="jenis_bansos" class="block text-gray-700 font-bold mb-2">Jenis Bansos:</label>
                            <input type="text" name="jenis_bansos" id="edit_jenis_bansos" class="border border-gray-300 p-2 w-full rounded" required>
                       
                            <label for="nilai" class="block text-gray-700 font-bold mb-2">Nilai:</label>
                            <input type="number" name="nilai" id="edit_nilai" class="border border-gray-300 p-2 w-full rounded" required>

                            <label for="keterangan" class="block text-gray-700 font-bold mb-2">Keterangan:</label>
                            <textarea name="keterangan" id="edit_keterangan" class="border border-gray-300 p-2 w-full rounded" required></textarea>

                            <div class="flex justify-end mt-4">
                                <button type="button" onclick="document.getElementById('modal-edit-data').classList.replace('flex', 'hidden')" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded mr-2">Batal</button>
                                <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Update</button>
                            </div>
                    </form>
                </div>
            </div>
            
                <script>
                function toggle_modal() {
                    const modal = document.getElementById('modal-tambah-data');
                    modal.classList.toggle('hidden');
                    modal.classList.toggle('flex');
                }
                function toggle_edit(data) {
                    const modal = document.getElementById('modal-edit-data');
                    //mengatur route pada action form secara dinamis
                    document.getElementById('form-edit').action = '/penerimabansoss/' + data.id;
                    //mengisi value input form dengan data item yan gdipilih
                    document.getElementById('edit_nama_warga').value = data.nama_warga;
                    document.getElementById('edit_alamat').value = data.alamat;
                    document.getElementById('edit_jenis_bansos').value = data.jenis_bansos;
                    document.getElementById('edit_nilai').value = data.nilai;
                    document.getElementById('edit_keterangan').value = data.keterangan;
                    modal.classList.remove('hidden');
                    modal.classList.add('flex');
                }
                </script>
        </div>
    </body>
</html>