import 'package:flutter/material.dart';
import 'package:get/get.dart';

import 'app/modules/auth/auth_controller.dart';
import 'app/routes/app_pages.dart';
import 'app/routes/app_routes.dart';

void main() {
  // Pastikan binding Flutter siap sebelum memanggil plugin native (seperti secure storage)
  WidgetsFlutterBinding.ensureInitialized();
  runApp(const SmartPassApp());
}

class SmartPassApp extends StatelessWidget {
  const SmartPassApp({super.key});

  @override
  Widget build(BuildContext context) {
    return GetMaterialApp(
      title: 'SmartPass',
      debugShowCheckedModeBanner: false,
      theme: ThemeData(
        colorScheme: ColorScheme.fromSeed(seedColor: Colors.indigo),
        useMaterial3: true,
      ),
      // Daftarkan AuthController sejak awal aplikasi sebelum halaman pertama dibuka
      initialBinding: AppBinding(),
      // Halaman pertama selalu SplashView untuk mengecek sesi tersimpan
      initialRoute: AppRoutes.splash,
      getPages: AppPages.pages,
    );
  }
}

// Binding global: AuthController aktif permanen sepanjang hidup aplikasi
class AppBinding extends Bindings {
  @override
  void dependencies() {
    Get.put<AuthController>(AuthController(), permanent: true);
  }
}
