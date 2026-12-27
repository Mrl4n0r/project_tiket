import 'package:flutter/material.dart';
import 'package:get/get.dart';

import '../../routes/app_pages.dart';
import '../../routes/app_routes.dart';
import 'auth_controller.dart';

// FR-01.3: cek token tersimpan lalu arahkan ke halaman sesuai role
class SplashView extends StatefulWidget {
  const SplashView({super.key});

  @override
  State<SplashView> createState() => _SplashViewState();
}

class _SplashViewState extends State<SplashView> {
  Worker? _initWorker;

  @override
  void initState() {
    super.initState();
    WidgetsBinding.instance.addPostFrameCallback((_) => _checkSession());
  }

  @override
  void dispose() {
    _initWorker?.dispose();
    super.dispose();
  }

  void _checkSession() {
    if (!mounted) return;
    final auth = Get.find<AuthController>();
    // Jika sesi sudah selesai dibaca, langsung navigasi
    if (auth.isInitialized.value) {
      _navigate(auth);
      return;
    }
    // Tunggu sampai proses baca secure storage selesai (menggunakan worker GetX)
    _initWorker = ever(auth.isInitialized, (bool ready) {
      if (ready && mounted) _navigate(auth);
    });
  }

  // Navigasi dengan offAllNamed agar user tidak bisa kembali ke splash via tombol back
  void _navigate(AuthController auth) {
    if (!auth.isLoggedIn) {
      Get.offAllNamed(AppRoutes.login);
      return;
    }

    final target = auth.isOfficer
        ? AppRoutes.officerScanner
        : AppRoutes.customerHome;
    final routeExists = AppPages.pages.any((p) => p.name == target);

    // Jika route belum dibuat (mis. /officer untuk Pertemuan 4), arahkan ke login agar tidak stuck
    Get.offAllNamed(routeExists ? target : AppRoutes.login);
  }

  @override
  Widget build(BuildContext context) {
    return const Scaffold(
      backgroundColor: Colors.indigo,
      body: Center(
        child: Column(
          mainAxisAlignment: MainAxisAlignment.center,
          children: [
            Icon(Icons.confirmation_number, size: 72, color: Colors.white),
            SizedBox(height: 16),
            Text(
              'SmartPass',
              style: TextStyle(
                color: Colors.white,
                fontSize: 28,
                fontWeight: FontWeight.bold,
              ),
            ),
            SizedBox(height: 32),
            CircularProgressIndicator(color: Colors.white70, strokeWidth: 2),
          ],
        ),
      ),
    );
  }
}
