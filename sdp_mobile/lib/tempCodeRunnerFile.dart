import 'package:flutter/material.dart';
import 'package:http/http.dart' as http;
import 'dart:convert';

void main() {
  runApp(const MyApp());
}

class MyApp extends StatelessWidget {
  const MyApp({super.key});

  @override
  Widget build(BuildContext context) {
    return MaterialApp(
      debugShowCheckedModeBanner: false,
      title: 'UAS PPB - Registrasi Perkara',
      theme: ThemeData(
        primarySwatch: Colors.indigo,
        scaffoldBackgroundColor: Colors.grey[100],
      ),
      home: const LoginPage(),
    );
  }
}

// Global Variabel Sesi Login
Map<String, dynamic>? loggedInUser;
const String baseUrl = 'http://127.0.0.1:8000/api'; // IP untuk Chrome Localhost

// =========================================================================
// 1. HALAMAN LOGIN (SEKARANG AMAN: HANYA EMAIL & PASSWORD)
// =========================================================================
class LoginPage extends StatefulWidget {
  const LoginPage({super.key});

  @override
  State<LoginPage> createState() => _LoginPageState();
}

class _LoginPageState extends State<LoginPage> {
  final TextEditingController _emailController = TextEditingController();
  final TextEditingController _passwordController = TextEditingController();
  bool _isLoading = false;

  Future<void> _login() async {
    if (_emailController.text.isEmpty || _passwordController.text.isEmpty) {
      ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Email dan Password wajib diisi!')));
      return;
    }

    setState(() => _isLoading = true);
    try {
      final response = await http.post(
        Uri.parse('$baseUrl/login'),
        headers: {"Content-Type": "application/json"},
        body: json.encode({
          'email': _emailController.text,
          'password': _passwordController.text,
        }),
      );

      final result = json.decode(response.body);

      if (response.statusCode == 200 && result['success'] == true) {
        // Data user diambil langsung dari database Laravel (Sudah include Nama, Role, No Telp dari DB)
        loggedInUser = result['user']; 

        if (mounted) {
          Navigator.pushReplacement(
            context,
            MaterialPageRoute(builder: (context) => const DashboardPage()),
          );
        }
      } else {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(
          content: Text(result['message'] ?? 'Email atau Password salah!'),
          backgroundColor: Colors.red,
        ));
      }
    } catch (e) {
      ScaffoldMessenger.of(context).showSnackBar(const SnackBar(
        content: Text('Gagal terhubung ke server! Pastikan API Laravel menyala.'),
        backgroundColor: Colors.red,
      ));
    } finally {
      setState(() => _isLoading = false);
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      body: Center(
        child: SingleChildScrollView(
          padding: const EdgeInsets.all(24.0),
          child: Column(
            mainAxisAlignment: MainAxisAlignment.center,
            children: [
              const Icon(Icons.gavel, size: 80, color: Colors.indigo),
              const SizedBox(height: 10),
              const Text('SIM REGISTRASI PERKARA', style: TextStyle(fontSize: 22, fontWeight: FontWeight.bold)),
              const SizedBox(height: 40),
              Card(
                elevation: 4,
                shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(15)),
                child: Padding(
                  padding: const EdgeInsets.all(20.0),
                  child: Column(
                    children: [
                      TextField(
                        controller: _emailController,
                        decoration: const InputDecoration(labelText: 'Email', prefixIcon: Icon(Icons.email)),
                      ),
                      const SizedBox(height: 15),
                      TextField(
                        controller: _passwordController,
                        obscureText: true,
                        decoration: const InputDecoration(labelText: 'Password', prefixIcon: Icon(Icons.lock)),
                      ),
                      const SizedBox(height: 25),
                      _isLoading
                          ? const CircularProgressIndicator()
                          : ElevatedButton(
                              style: ElevatedButton.styleFrom(
                                minimumSize: const Size.fromHeight(50),
                                backgroundColor: Colors.indigo,
                                shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(10)),
                              ),
                              onPressed: _login,
                              child: const Text('Masuk', style: TextStyle(color: Colors.white, fontSize: 16)),
                            ),
                    ],
                  ),
                ),
              ),
            ],
          ),
        ),
      ),
    );
  }
}

// =========================================================================
// 2. HALAMAN DASHBOARD (ADA MENU MANAJEMEN PETUGAS JIKA LOGIN SEBAGAI ADMIN)
// =========================================================================
class DashboardPage extends StatefulWidget {
  const DashboardPage({super.key});

  @override
  State<DashboardPage> createState() => _DashboardPageState();
}

class _DashboardPageState extends State<DashboardPage> {
  @override
  Widget build(BuildContext context) {
    bool isAdmin = loggedInUser?['role'] == 'Admin';

    return Scaffold(
      appBar: AppBar(
        title: const Text('Dashboard'),
        backgroundColor: Colors.indigo,
        foregroundColor: Colors.white,
        actions: [
          IconButton(
            icon: const Icon(Icons.logout),
            onPressed: () {
              loggedInUser = null;
              Navigator.pushReplacement(context, MaterialPageRoute(builder: (context) => const LoginPage()));
            },
          )
        ],
      ),
      body: Padding(
        padding: const EdgeInsets.all(20.0),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Text('Halo, ${loggedInUser?['name']}', style: const TextStyle(fontSize: 22, fontWeight: FontWeight.bold)),
            Text('Akses: ${loggedInUser?['role']}', style: TextStyle(fontSize: 16, color: Colors.grey[700])),
            const SizedBox(height: 30),
            
            // Grid Menu Utama
            Expanded(
              child: GridView.count(
                crossAxisCount: 2,
                crossAxisSpacing: 15,
                mainAxisSpacing: 15,
                children: [
                  // Menu 1: Data Registrasi (Bisa diakses Admin & Petugas)
                  InkWell(
                    onTap: () => Navigator.push(context, MaterialPageRoute(builder: (context) => const JenisRegistrasiPage())),
                    child: Card(
                      elevation: 3,
                      color: Colors.blue.shade50,
                      child: const Column(
                        mainAxisAlignment: MainAxisAlignment.center,
                        children: [
                          Icon(Icons.folder_shared, size: 50, color: Colors.blue),
                          SizedBox(height: 10),
                          Text('Data Registrasi', style: TextStyle(fontWeight: FontWeight.bold)),
                        ],
                      ),
                    ),
                  ),
                  
                  // Menu 2: Profil Saya (Bisa diakses Admin & Petugas)
                  InkWell(
                    onTap: () {
                      Navigator.push(context, MaterialPageRoute(builder: (context) => const ProfilePage())).then((_) {
                        setState(() {}); 
                      });
                    },
                    child: Card(
                      elevation: 3,
                      color: Colors.orange.shade50,
                      child: const Column(
                        mainAxisAlignment: MainAxisAlignment.center,
                        children: [
                          Icon(Icons.person, size: 50, color: Colors.orange),
                          SizedBox(height: 10),
                          Text('Profil Saya', style: TextStyle(fontWeight: FontWeight.bold)),
                        ],
                      ),
                    ),
                  ),

                  // Menu 3: Kelola Petugas (HANYA MUNCUL JIKA YANG LOGIN ADALAH ADMIN)
                  if (isAdmin)
                    InkWell(
                      onTap: () => Navigator.push(context, MaterialPageRoute(builder: (context) => const KelolaPetugasPage())),
                      child: Card(
                        elevation: 3,
                        color: Colors.green.shade50,
                        child: const Column(
                          mainAxisAlignment: MainAxisAlignment.center,
                          children: [
                            Icon(Icons.people_alt, size: 50, color: Colors.green),
                            SizedBox(height: 10),
                            Text('Manajemen Petugas', style: TextStyle(fontWeight: FontWeight.bold), textAlign: TextAlign.center),                          ],
                        ),
                      ),
                    ),
                ],
              ),
            )
          ],
        ),
      ),
    );
  }
}

// =========================================================================
// 3. HALAMAN PROFIL (MENAMPILKAN NAMA, EMAIL, ROLE, & NO TELP)
// =========================================================================
class ProfilePage extends StatefulWidget {
  const ProfilePage({super.key});

  @override
  State<ProfilePage> createState() => _ProfilePageState();
}

class _ProfilePageState extends State<ProfilePage> {
  final TextEditingController _nameController = TextEditingController();
  final TextEditingController _emailController = TextEditingController();
  final TextEditingController _phoneController = TextEditingController();
  final TextEditingController _passwordController = TextEditingController();
  bool _isLoading = false;

  void _showEditDialog() {
    _nameController.text = loggedInUser?['name'] ?? '';
    _emailController.text = loggedInUser?['email'] ?? '';
    _phoneController.text = loggedInUser?['phone'] ?? ''; // Mengambil no telp dari sesi
    _passwordController.clear(); 

    bool isAdmin = loggedInUser?['role'] == 'Admin';

    showModalBottomSheet(
      context: context,
      isScrollControlled: true,
      shape: const RoundedRectangleBorder(borderRadius: BorderRadius.vertical(top: Radius.circular(20))),
      builder: (context) => Padding(
        padding: EdgeInsets.only(
          bottom: MediaQuery.of(context).viewInsets.bottom,
          top: 20, left: 20, right: 20
        ),
        child: StatefulBuilder(
          builder: (context, setModalState) {
            return Column(
              mainAxisSize: MainAxisSize.min,
              children: [
                const Text('Edit Profil', style: TextStyle(fontSize: 18, fontWeight: FontWeight.bold)),
                const SizedBox(height: 15),
                TextField(controller: _nameController, decoration: const InputDecoration(labelText: 'Nama Lengkap', border: OutlineInputBorder())),
                const SizedBox(height: 10),
                TextField(controller: _phoneController, keyboardType: TextInputType.phone, decoration: const InputDecoration(labelText: 'No. Telepon', border: OutlineInputBorder())),
                const SizedBox(height: 10),
                TextField(
                  controller: _emailController, 
                  enabled: isAdmin, 
                  decoration: InputDecoration(
                    labelText: 'Email', border: const OutlineInputBorder(),
                    fillColor: isAdmin ? Colors.transparent : Colors.grey.shade200, filled: !isAdmin,
                  )
                ),
                const SizedBox(height: 10),
                if (isAdmin)
                  TextField(
                    controller: _passwordController,
                    obscureText: true,
                    decoration: const InputDecoration(labelText: 'Password Baru (Kosongkan jika tidak diganti)', border: OutlineInputBorder())
                  ),
                const SizedBox(height: 20),
                _isLoading
                  ? const CircularProgressIndicator()
                  : ElevatedButton(
                      style: ElevatedButton.styleFrom(minimumSize: const Size.fromHeight(50), backgroundColor: Colors.indigo),
                      onPressed: () async {
                        setModalState(() => _isLoading = true); 
                        await _updateProfile(isAdmin);
                        if (context.mounted) setModalState(() => _isLoading = false);
                      },
                      child: const Text('Simpan Perubahan', style: TextStyle(color: Colors.white, fontSize: 16)),
                    ),
                const SizedBox(height: 30),
              ],
            );
          }
        ),
      ),
    );
  }

  Future<void> _updateProfile(bool isAdmin) async {
    final userId = loggedInUser?['id'];
    bool isPasswordChanged = isAdmin && _passwordController.text.isNotEmpty;
    
    final Map<String, dynamic> bodyData = {
      'name': _nameController.text,
      'email': _emailController.text,
      'phone': _phoneController.text,
    };

    if (isPasswordChanged) {
      bodyData['password'] = _passwordController.text;
    }

    try {
      final response = await http.put(
        Uri.parse('$baseUrl/users/$userId'),
        headers: {"Content-Type": "application/json", "Accept": "application/json"},
        body: json.encode(bodyData),
      );

      final result = json.decode(response.body);

      if (response.statusCode == 200 && result['success'] == true) {
        if (isPasswordChanged) {
          loggedInUser = null;
          if (context.mounted) {
            Navigator.pop(context);
            ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Password diubah! Silakan login ulang.'), backgroundColor: Colors.green));
            Navigator.pushAndRemoveUntil(context, MaterialPageRoute(builder: (context) => const LoginPage()), (route) => false);
          }
        } else {
          setState(() {
            loggedInUser = result['data']; 
          });
          if (context.mounted) {
            ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Profil diperbarui!'), backgroundColor: Colors.green));
            Navigator.pop(context);
          }
        }
      } else {
        if (context.mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Gagal: ${result['message']}'), backgroundColor: Colors.red));
      }
    } catch (e) {
      if (context.mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e'), backgroundColor: Colors.red));
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: const Text('Profil Pengguna'), backgroundColor: Colors.indigo, foregroundColor: Colors.white),
      body: Center(
        child: Padding(
          padding: const EdgeInsets.all(20.0),
          child: Card(
            elevation: 4,
            shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(15)),
            child: Padding(
              padding: const EdgeInsets.all(30.0),
              child: Column(
                mainAxisSize: MainAxisSize.min,
                children: [
                  const Icon(Icons.account_circle, size: 100, color: Colors.grey),
                  const SizedBox(height: 15),
                  Text(loggedInUser?['name'] ?? '-', style: const TextStyle(fontSize: 24, fontWeight: FontWeight.bold)),
                  Text(loggedInUser?['email'] ?? '-', style: const TextStyle(fontSize: 16, color: Colors.black54)),
                  Text('Telp: ${loggedInUser?['phone'] ?? '-'}', style: const TextStyle(fontSize: 16, color: Colors.black54)),
                  const SizedBox(height: 15),
                  Chip(
                    label: Text('Role: ${loggedInUser?['role']}', style: const TextStyle(color: Colors.white, fontWeight: FontWeight.bold)),
                    backgroundColor: Colors.indigo,
                  ),
                  const SizedBox(height: 20),
                  ElevatedButton.icon(
                    onPressed: _showEditDialog,
                    icon: const Icon(Icons.edit, color: Colors.white),
                    label: const Text('Edit Profil', style: TextStyle(color: Colors.white)),
                    style: ElevatedButton.styleFrom(backgroundColor: Colors.orange, shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(10))),
                  )
                ],
              ),
            ),
          ),
        ),
      ),
    );
  }
}

// =========================================================================
// 4. HALAMAN BARU: MANAJEMEN PETUGAS (KHUSUS ADMIN UNTUK CRUD + RESET PASS PETUGAS)
// =========================================================================
class KelolaPetugasPage extends StatefulWidget {
  const KelolaPetugasPage({super.key});

  @override
  State<KelolaPetugasPage> createState() => _KelolaPetugasPageState();
}

class _KelolaPetugasPageState extends State<KelolaPetugasPage> {
  List _userList = [];
  bool _isLoading = true;
  bool _isSaving = false;

  final TextEditingController _nameCtrl = TextEditingController();
  final TextEditingController _emailCtrl = TextEditingController();
  final TextEditingController _phoneCtrl = TextEditingController();
  final TextEditingController _passCtrl = TextEditingController();

  @override
  void initState() {
    super.initState();
    _fetchPetugas();
  }

  // Mengambil daftar seluruh pengguna dari API Laravel
  Future<void> _fetchPetugas() async {
    setState(() => _isLoading = true);
    try {
      // Pastikan route API Laravel ini tersedia (misal: GET /api/users)
      final response = await http.get(Uri.parse('$baseUrl/users'));
      if (response.statusCode == 200) {
        setState(() {
          _userList = json.decode(response.body)['data'];
        });
      }
    } catch (e) {
      debugPrint("Gagal load petugas: $e");
    } finally {
      setState(() => _isLoading = false);
    }
  }

  // Mengirim Data Tambah/Edit Petugas ke Laravel
  Future<bool> _savePetugas(int? id) async {
    if (_nameCtrl.text.isEmpty || _emailCtrl.text.isEmpty) {
      ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Nama dan Email tidak boleh kosong!')));
      return false;
    }

    setState(() => _isSaving = true);
    final Map<String, dynamic> bodyData = {
      'name': _nameCtrl.text,
      'email': _emailCtrl.text,
      'phone': _phoneCtrl.text,
      'role': 'Petugas', // Secara otomatis diset sebagai Petugas
    };

    // Jika membuat baru atau mengganti password
    if (_passCtrl.text.isNotEmpty) {
      bodyData['password'] = _passCtrl.text;
    }

    try {
      http.Response response;
      if (id == null) {
        // Tambah Akun Baru (POST /api/users atau /api/register)
        response = await http.post(Uri.parse('$baseUrl/users'), headers: {"Content-Type": "application/json"}, body: json.encode(bodyData));
      } else {
        // Edit/Reset Password Akun Petugas (PUT /api/users/{id})
        response = await http.put(Uri.parse('$baseUrl/users/$id'), headers: {"Content-Type": "application/json"}, body: json.encode(bodyData));
      }

      if (response.statusCode == 200 || response.statusCode == 201) {
        _fetchPetugas();
        return true;
      } else {
        return false;
      }
    } catch (e) {
      return false;
    } finally {
      setState(() => _isSaving = false);
    }
  }

  Future<void> _deletePetugas(int id) async {
    try {
      await http.delete(Uri.parse('$baseUrl/users/$id'));
      _fetchPetugas();
    } catch (e) {
      debugPrint("Gagal hapus: $e");
    }
  }

  void _showFormDialog(Map<String, dynamic>? user) {
    bool isEdit = user != null;
    if (isEdit) {
      _nameCtrl.text = user['name'] ?? '';
      _emailCtrl.text = user['email'] ?? '';
      _phoneCtrl.text = user['phone'] ?? '';
      _passCtrl.clear(); // Untuk ganti password petugas tinggal diisi kolom ini
    } else {
      _nameCtrl.clear(); _emailCtrl.clear(); _phoneCtrl.clear(); _passCtrl.clear();
    }

    showModalBottomSheet(
      context: context,
      isScrollControlled: true,
      shape: const RoundedRectangleBorder(borderRadius: BorderRadius.vertical(top: Radius.circular(20))),
      builder: (context) => Padding(
        padding: EdgeInsets.only(bottom: MediaQuery.of(context).viewInsets.bottom, top: 20, left: 20, right: 20),
        child: SingleChildScrollView(
          child: StatefulBuilder(
            builder: (context, setModalState) {
              return Column(
                mainAxisSize: MainAxisSize.min,
                children: [
                  Text(isEdit ? 'Edit / Reset Password Petugas' : 'Tambah Petugas Baru', style: const TextStyle(fontSize: 18, fontWeight: FontWeight.bold)),
                  const SizedBox(height: 15),
                  TextField(controller: _nameCtrl, decoration: const InputDecoration(labelText: 'Nama Petugas', border: OutlineInputBorder())),
                  const SizedBox(height: 10),
                  TextField(controller: _emailCtrl, decoration: const InputDecoration(labelText: 'Email Login', border: OutlineInputBorder())),
                  const SizedBox(height: 10),
                  TextField(controller: _phoneCtrl, keyboardType: TextInputType.phone, decoration: const InputDecoration(labelText: 'No. Telepon', border: OutlineInputBorder())),
                  const SizedBox(height: 10),
                  TextField(
                    controller: _passCtrl,
                    obscureText: true,
                    decoration: InputDecoration(
                      labelText: isEdit ? 'Masukkan Password Baru (Kosongkan jika tidak diganti)' : 'Password Utama',
                      border: const OutlineInputBorder()
                    )
                  ),
                  const SizedBox(height: 20),
                  _isSaving
                    ? const CircularProgressIndicator()
                    : ElevatedButton(
                        style: ElevatedButton.styleFrom(minimumSize: const Size.fromHeight(50), backgroundColor: Colors.indigo),
                        onPressed: () async {
                          bool success = await _savePetugas(user?['id']);
                          if (success && context.mounted) Navigator.pop(context);
                        },
                        child: const Text('Simpan Data Petugas', style: TextStyle(color: Colors.white)),
                      ),
                  const SizedBox(height: 30),
                ],
              );
            },
          ),
        ),
      ),
    );
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: const Text('Manajemen Petugas'), backgroundColor: Colors.indigo, foregroundColor: Colors.white),
      body: _isLoading
        ? const Center(child: CircularProgressIndicator())
        : ListView.builder(
            itemCount: _userList.length,
            itemBuilder: (context, index) {
              final user = _userList[index];
              // Menyembunyikan akun Admin agar admin tidak menghapus dirinya sendiri di list ini
              if (user['role'] == 'Admin') return const SizedBox();

              return Card(
                margin: const EdgeInsets.symmetric(horizontal: 15, vertical: 8),
                child: ListTile(
                  leading: const CircleAvatar(backgroundColor: Colors.green, child: Icon(Icons.person, color: Colors.white)),
                  title: Text(user['name'] ?? '', style: const TextStyle(fontWeight: FontWeight.bold)),
                  subtitle: Text('Email: ${user['email']}\nTelp: ${user['phone'] ?? '-'}'),
                  isThreeLine: true,
                  trailing: Row(
                    mainAxisSize: MainAxisSize.min,
                    children: [
                      IconButton(icon: const Icon(Icons.edit, color: Colors.orange), onPressed: () => _showFormDialog(user)),
                      IconButton(icon: const Icon(Icons.delete, color: Colors.red), onPressed: () => _deletePetugas(user['id'])),
                    ],
                  ),
                ),
              );
            },
          ),
      floatingActionButton: FloatingActionButton(
        onPressed: () => _showFormDialog(null),
        backgroundColor: Colors.indigo,
        child: const Icon(Icons.add, color: Colors.white),
      ),
    );
  }
}

// =========================================================================
// 5. HALAMAN CRUD JENIS REGISTRASI
// =========================================================================
class JenisRegistrasiPage extends StatefulWidget {
  const JenisRegistrasiPage({super.key});

  @override
  State<JenisRegistrasiPage> createState() => _JenisRegistrasiPageState();
}

class _JenisRegistrasiPageState extends State<JenisRegistrasiPage> {
  List _dataList = [];
  bool _isLoading = true;
  bool _isSaving = false;

  final TextEditingController _idController = TextEditingController();
  final TextEditingController _jenisController = TextEditingController();
  final TextEditingController _urutanController = TextEditingController();
  final TextEditingController _keteranganController = TextEditingController();
  String _keperluanPeradilan = 'Tidak'; 

  @override
  void initState() {
    super.initState();
    _fetchData(); 
  }

  Future<void> _fetchData() async {
    setState(() => _isLoading = true);
    try {
      final response = await http.get(Uri.parse('$baseUrl/jenis-registrasi'));
      if (response.statusCode == 200) {
        setState(() {
          _dataList = json.decode(response.body)['data'];
        });
      }
    } catch (e) {
      debugPrint("Gagal Fetch Data: $e");
    } finally {
      setState(() => _isLoading = false);
    }
  }

  Future<bool> _saveData(int? id) async {
    if (_idController.text.isEmpty || _jenisController.text.isEmpty || _urutanController.text.isEmpty) {
      ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('ID, Nama Jenis, dan Urutan tidak boleh kosong!')));
      return false;
    }

    setState(() => _isSaving = true);
    
    final Map<String, dynamic> bodyData = {
      'user_id': loggedInUser?['id'], 
      'id_jenis_registrasi': _idController.text,
      'jenis_registrasi': _jenisController.text,
      'urutan_tampil': int.tryParse(_urutanController.text) ?? 0, 
      'keterangan': _keteranganController.text,
      'keperluan_peradilan': _keperluanPeradilan,
    };

    try {
      http.Response response;
      if (id == null) {
        response = await http.post(Uri.parse('$baseUrl/jenis-registrasi'), headers: {"Content-Type": "application/json"}, body: json.encode(bodyData));
      } else {
        response = await http.put(Uri.parse('$baseUrl/jenis-registrasi/$id'), headers: {"Content-Type": "application/json"}, body: json.encode(bodyData));
      }

      if (response.statusCode == 200 || response.statusCode == 201) {
        _fetchData();
        ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Data berhasil disimpan!'), backgroundColor: Colors.green));
        return true; 
      } else {
        ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Gagal menyimpan data!'), backgroundColor: Colors.red));
        return false;
      }
    } catch (e) {
      return false;
    } finally {
      setState(() => _isSaving = false);
    }
  }

  Future<void> _deleteData(int id) async {
    try {
      await http.delete(Uri.parse('$baseUrl/jenis-registrasi/$id'));
      _fetchData();
      ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Data dihapus!')));
    } catch (e) {
      debugPrint("Gagal Delete Data: $e");
    }
  }

  void _showFormDialog(Map<String, dynamic>? item) {
    bool isEdit = item != null;
    if (isEdit) {
      _idController.text = item['id_jenis_registrasi'].toString();
      _jenisController.text = item['jenis_registrasi'].toString();
      _urutanController.text = item['urutan_tampil'].toString();
      _keteranganController.text = item['keterangan']?.toString() ?? '';
      _keperluanPeradilan = item['keperluan_peradilan'].toString();
    } else {
      _idController.clear(); _jenisController.clear(); _urutanController.clear(); _keteranganController.clear();
      _keperluanPeradilan = 'Tidak';
    }

    showModalBottomSheet(
      context: context, 
      isScrollControlled: true,
      shape: const RoundedRectangleBorder(borderRadius: BorderRadius.vertical(top: Radius.circular(20))),
      builder: (context) => Padding(
        padding: EdgeInsets.only(bottom: MediaQuery.of(context).viewInsets.bottom, top: 20, left: 20, right: 20),
        child: SingleChildScrollView(
          child: StatefulBuilder(
            builder: (context, setModalState) {
              return Column(
                mainAxisSize: MainAxisSize.min,
                children: [
                  Text(isEdit ? 'Edit Data Registrasi' : 'Tambah Data Registrasi', style: const TextStyle(fontSize: 18, fontWeight: FontWeight.bold)),
                  const SizedBox(height: 15),
                  TextField(controller: _idController, enabled: !isEdit, decoration: const InputDecoration(labelText: 'ID Registrasi (Unique)', border: OutlineInputBorder())),
                  const SizedBox(height: 10),
                  TextField(controller: _jenisController, decoration: const InputDecoration(labelText: 'Nama Jenis Registrasi', border: OutlineInputBorder())),
                  const SizedBox(height: 10),
                  TextField(controller: _urutanController, keyboardType: TextInputType.number, decoration: const InputDecoration(labelText: 'Urutan Tampil (Angka)', border: OutlineInputBorder())),
                  const SizedBox(height: 10),
                  TextField(controller: _keteranganController, decoration: const InputDecoration(labelText: 'Keterangan', border: OutlineInputBorder())),
                  const SizedBox(height: 15),
                  const Align(alignment: Alignment.centerLeft, child: Text('Keperluan Peradilan:', style: TextStyle(fontWeight: FontWeight.bold))),
                  Row(
                    children: [
                      Radio<String>(value: 'Ya', groupValue: _keperluanPeradilan, onChanged: (val) => setModalState(() => _keperluanPeradilan = val!)), const Text('Ya'),
                      const SizedBox(width: 20),
                      Radio<String>(value: 'Tidak', groupValue: _keperluanPeradilan, onChanged: (val) => setModalState(() => _keperluanPeradilan = val!)), const Text('Tidak'),
                    ],
                  ),
                  const SizedBox(height: 20),
                  _isSaving 
                    ? const CircularProgressIndicator()
                    : ElevatedButton(
                        style: ElevatedButton.styleFrom(minimumSize: const Size.fromHeight(50), backgroundColor: Colors.indigo),
                        onPressed: () async { 
                          bool success = await _saveData(item?['id']); 
                          if (success && context.mounted) Navigator.pop(context); 
                        },
                        child: const Text('Simpan Data', style: TextStyle(color: Colors.white, fontSize: 16)),
                      ),
                  const SizedBox(height: 30),
                ],
              );
            },
          ),
        ),
      ),
    );
  }

  @override
  Widget build(BuildContext context) {
    bool isAdmin = loggedInUser?['role'] == 'Admin'; 

    return Scaffold(
      appBar: AppBar(title: const Text('Data Registrasi'), backgroundColor: Colors.indigo, foregroundColor: Colors.white),
      body: _isLoading 
        ? const Center(child: CircularProgressIndicator()) 
        : _dataList.isEmpty 
          ? const Center(child: Text("Belum ada data registrasi."))
          : ListView.builder(
              itemCount: _dataList.length,
              itemBuilder: (context, index) {
                final item = _dataList[index];
                return Card(
                  margin: const EdgeInsets.symmetric(horizontal: 15, vertical: 8),
                  elevation: 2,
                  child: ListTile(
                    leading: CircleAvatar(
                      backgroundColor: Colors.indigo.shade100,
                      child: Text(item['urutan_tampil'].toString()),
                    ),
                    title: Text('${item['id_jenis_registrasi']} - ${item['jenis_registrasi']}', style: const TextStyle(fontWeight: FontWeight.bold)),
                    subtitle: Text('Keperluan Peradilan: ${item['keperluan_peradilan']}\nKet: ${item['keterangan'] ?? '-'}'),
                    isThreeLine: true,
                    trailing: isAdmin ? Row(
                      mainAxisSize: MainAxisSize.min,
                      children: [
                        IconButton(icon: const Icon(Icons.edit, color: Colors.orange), onPressed: () => _showFormDialog(item)),
                        IconButton(icon: const Icon(Icons.delete, color: Colors.red), onPressed: () => _deleteData(item['id'])),
                      ],
                    ) : const SizedBox(),
                  ),
                );
              },
            ),
      floatingActionButton: FloatingActionButton(
        onPressed: () => _showFormDialog(null),
        backgroundColor: Colors.indigo,
        child: const Icon(Icons.add, color: Colors.white),
      ),
    );
  }
}