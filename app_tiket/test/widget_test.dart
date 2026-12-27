import 'package:flutter/material.dart';
import 'package:flutter_test/flutter_test.dart';
import 'package:get/get.dart';

import 'package:smartpass_mobile/app/core/storage/secure_storage.dart';
import 'package:smartpass_mobile/app/modules/auth/auth_controller.dart';
import 'package:smartpass_mobile/app/modules/auth/login_view.dart';

// Implementasi palsu SessionStorage untuk pengujian tanpa platform channel
class _FakeSessionStorage implements SessionStorage {
  String? _token;
  String? _role;
  String? _name;

  @override
  Future<void> saveSession({
    required String token,
    required String role,
    required String name,
    required String email,
  }) async {
    _token = token;
    _role = role;
    _name = name;
  }

  @override
  Future<String?> get token async => _token;

  @override
  Future<String?> get role async => _role;

  @override
  Future<String?> get userName async => _name;

  @override
  Future<void> clear() async {
    _token = null;
    _role = null;
    _name = null;
  }
}

void main() {
  tearDown(Get.reset);

  testWidgets('Halaman LoginView menampilkan form email, password, dan tombol Masuk',
      (WidgetTester tester) async {
    Get.put<AuthController>(AuthController(storage: _FakeSessionStorage()));

    await tester.pumpWidget(
      const GetMaterialApp(home: LoginView()),
    );

    expect(find.text('SmartPass'), findsOneWidget);
    expect(find.byKey(const Key('emailField')), findsOneWidget);
    expect(find.byKey(const Key('passwordField')), findsOneWidget);
    expect(find.byKey(const Key('loginButton')), findsOneWidget);
  });
}
