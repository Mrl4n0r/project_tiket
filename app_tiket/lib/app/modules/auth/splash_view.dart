import 'package:flutter/material.dart';
import 'package:get/get.dart';

import '../../routes/app_routes.dart';
import 'auth_controller.dart';

// FR-01.3: cek token tersimpan lalu arahkan ke halaman sesuai role
class SplashView extends StatefulWidget {
  const SplashView({super.key});

  @override
  State<SplashView> createState() => _SplashViewState();
}

class _SplashViewState extends State<SplashView> {
  @override
  void initState() {
    super.initState();
    _checkSession();
  }

  void _checkSession() {
    final auth = Get.find<AuthController>();
    // Jika sesi sudah selesai dibaca, langsung navigasi
    if (auth.isInitialized.value) {
      _navigate(auth);
      return;
    }
    // Tunggu sampai proses baca secure storage selesai (menggunakan worker GetX)
    ever(auth.isInitialized, (bool ready) {
      if (ready) _navigate(auth);
    });
  }

  // Navigasi dengan offAllNamed agar user tidak bisa kembali ke splash via tombol back
  void _navigate(AuthController auth) {
    if (!auth.isLoggedIn) {
      Get.offAllNamed(AppRoutes.login);
    } else if (auth.isOfficer) {
      Get.offAllNamed(AppRoutes.officerScanner);
    } else {
      Get.offAllNamed(AppRoutes.customerHome);
    }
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
