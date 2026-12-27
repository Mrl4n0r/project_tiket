import 'package:envied/envied.dart';

part 'env.g.dart';

// Konfigurasi environment — nilai BASE_URL diambil dari file .env saat build
// sehingga alamat server tidak ditulis langsung (hardcode) di kode UI
@Envied(path: '.env')
abstract class Env {
  // obfuscate: true menyamarkan nilai BASE_URL saat aplikasi di-build release
  @EnviedField(varName: 'BASE_URL', obfuscate: true)
  static String baseUrl = _Env.baseUrl;
}
