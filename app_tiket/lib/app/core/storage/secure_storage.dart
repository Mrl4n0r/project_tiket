import 'package:flutter_secure_storage/flutter_secure_storage.dart';

// Kontrak penyimpanan sesi — memungkinkan implementasi palsu (fake) untuk unit test
abstract class SessionStorage {
  Future<void> saveSession({
    required String token,
    required String role,
    required String name,
    required String email,
  });
  Future<String?> get token;
  Future<String?> get role;
  Future<String?> get userName;
  Future<void> clear();
}

// Implementasi produksi: flutter_secure_storage (terenkripsi di Keystore/Keychain)
class SecureStorage implements SessionStorage {
  static const _keyToken = 'access_token';
  static const _keyRole = 'role';
  static const _keyName = 'user_name';
  static const _keyEmail = 'user_email';

  final FlutterSecureStorage _storage = const FlutterSecureStorage();

  // Simpan seluruh data sesi pengguna setelah login berhasil
  @override
  Future<void> saveSession({
    required String token,
    required String role,
    required String name,
    required String email,
  }) async {
    await _storage.write(key: _keyToken, value: token);
    await _storage.write(key: _keyRole, value: role);
    await _storage.write(key: _keyName, value: name);
    await _storage.write(key: _keyEmail, value: email);
  }

  @override
  Future<String?> get token => _storage.read(key: _keyToken);

  @override
  Future<String?> get role => _storage.read(key: _keyRole);

  @override
  Future<String?> get userName => _storage.read(key: _keyName);

  // Hapus seluruh data sesi saat logout atau token kedaluwarsa (401)
  @override
  Future<void> clear() => _storage.deleteAll();
}
