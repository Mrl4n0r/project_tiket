import 'package:flutter/material.dart';
import 'package:get/get.dart';

import '../modules/auth/auth_controller.dart';
import '../modules/auth/login_view.dart';
import '../modules/auth/splash_view.dart';
import '../modules/customer_home/customer_home_controller.dart';
import '../modules/customer_home/customer_home_view.dart';
import '../modules/order/order_controller.dart';
import '../modules/order/order_view.dart';
import 'app_routes.dart';

// Middleware: wajib sudah login untuk mengakses halaman terproteksi
class AuthMiddleware extends GetMiddleware {
  @override
  RouteSettings? redirect(String? route) {
    final auth = Get.find<AuthController>();
    if (!auth.isLoggedIn) return const RouteSettings(name: AppRoutes.login);
    return null;
  }
}

// Middleware: batasi akses halaman berdasarkan role pengguna ('customer' / 'officer')
class RoleMiddleware extends GetMiddleware {
  final String requiredRole;
  RoleMiddleware(this.requiredRole);

  @override
  RouteSettings? redirect(String? route) {
    final auth = Get.find<AuthController>();
    if (!auth.isLoggedIn) return const RouteSettings(name: AppRoutes.login);
    if (auth.role.value != requiredRole) {
      // Arahkan user ke halaman utama sesuai role-nya masing-masing
      return RouteSettings(
        name: auth.isOfficer
            ? AppRoutes.officerScanner
            : AppRoutes.customerHome,
      );
    }
    return null;
  }
}

// Registrasi seluruh route + binding controller per modul
abstract class AppPages {
  static final pages = <GetPage>[
    GetPage(name: AppRoutes.splash, page: () => const SplashView()),
    GetPage(name: AppRoutes.login, page: () => const LoginView()),
    // Pertemuan 2: katalog event & pemesanan tiket (khusus role customer)
    GetPage(
      name: AppRoutes.customerHome,
      page: () => const CustomerHomeView(),
      binding: BindingsBuilder(() {
        Get.lazyPut<CustomerHomeController>(() => CustomerHomeController());
      }),
      middlewares: [RoleMiddleware('customer')],
    ),
    GetPage(
      name: AppRoutes.order,
      page: () => const OrderView(),
      binding: BindingsBuilder(() {
        Get.lazyPut<OrderController>(() => OrderController());
      }),
      middlewares: [RoleMiddleware('customer')],
    ),
    // Pertemuan 3: + myTickets
    // Pertemuan 4: + officerScanner
  ];
}
