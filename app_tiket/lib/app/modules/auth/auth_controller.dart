import 'package:get/get.dart';

import '../../core/storage/secure_storage.dart';
import '../../data/models/user_model.dart';
import '../../data/providers/api_provider.dart';
import '../../routes/app_routes.dart';

// Controller sesi global: mengelola login, logout, dan auto-routing berdasarkan role
class AuthController extends GetxController {
  final SessionStorage storage;
  final ApiProvider api;

  // Dependency opsional agar mudah di-mock saat unit test
  AuthController({SessionStorage? storage, ApiProvider? api})
      : storage = storage ?? SecureStorage(),
        api = api ?? ApiProvider();

  // State reaktif (.obs) yang dipantau oleh SplashView dan LoginView
  final isInitialized = false.obs;
  final isLoading = false.obs;

  // RxnString = RxString yang boleh bernilai null (ketika belum login)
  final RxnString token = RxnString();
  final RxnString role = RxnString();
  final RxnString userName = RxnString();

  bool get isLoggedIn => token.value != null && token.value!.isNotEmpty;
  bool get isOfficer => role.value == 'officer';
  bool get isCustomer => role.value == 'customer';

  @override
  void onInit() {
    super.onInit();
    // Saat aplikasi pertama kali dibuka, muat sesi lama dari secure storage
    _loadSession();
  }

  Future<void> _loadSession() async {
    try {
      token.value = await storage.token;
      role.value = await storage.role;
      userName.value = await storage.userName;
    } catch (_) {
      // Jika secure storage error (mis. Keystore/enkripsi berubah), bersihkan sesi agar tidak stuck di Splash
      try {
        await storage.clear();
      } catch (_) {}
      token.value = null;
      role.value = null;
      userName.value = null;
    } finally {
      // Pastikan isInitialized selalu true agar SplashView bisa lanjut navigasi
      isInitialized.value = true;
    }
  }

  // FR-01.1: login email+password; FR-01.3: arahkan sesuai role
  Future<bool> login(String email, String password) async {
    isLoading.value = true;
    UserModel? loggedInUser;
    try {
      final result = await api.login(email, password);
      // Simpan token dan info user ke storage terenkripsi
      await storage.saveSession(
        token: result.token,
        role: result.user.role,
        name: result.user.name,
        email: result.user.email,
      );
      token.value = result.token;
      role.value = result.user.role;
      userName.value = result.user.name;
      loggedInUser = result.user;
    } catch (_) {
      return false;
    } finally {
      isLoading.value = false;
    }
    // Panggil navigasi di luar try/catch agar error route yang belum dibuat di Pertemuan 1
    // tidak tertangkap sebagai "Login Gagal"
    routeAfterLogin(loggedInUser);
    return true;
  }

  // Logout: cabut token di server (best-effort), lalu hapus sesi lokal & kembali ke login
  Future<void> logout() async {
    try {
      await api.logout(); // revoke token di server (tetap lanjut walau offline)
    } catch (_) {}
    await storage.clear();
    token.value = null;
    role.value = null;
    userName.value = null;
    goToLogin();
  }

  // Titik navigasi diekstrak ke method agar bisa di-override saat unit test
  void routeAfterLogin(UserModel user) {
    Get.offAllNamed(
      user.isOfficer ? AppRoutes.officerScanner : AppRoutes.customerHome,
    );
  }

  void goToLogin() => Get.offAllNamed(AppRoutes.login);
}
