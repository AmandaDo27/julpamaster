#include <WiFi.h>
#include <HTTPClient.h>
#include <SPI.h>
#include <MFRC522.h>

// --- Konfigurasi Pin RC522 ---
#define SS_PIN 21   // SDA ke D21
#define RST_PIN 22  // RST ke D22

// --- Konfigurasi SPI (pin default ESP32) ---
// SCK = 18, MISO = 19, MOSI = 23, SS = 21

// --- Konfigurasi WiFi ---
const char* ssid = "Zulfa's M53";
const char* password = "istrinyakyungsoo";

// --- Konfigurasi Server ---
const char* host = "10.149.199.228";  // Ganti sesuai IP server kamu
const int httpPort = 80;

// --- Objek RFID dan WiFi Client ---
MFRC522 mfrc522(SS_PIN, RST_PIN);
WiFiClient client;

// --- Fungsi untuk koneksi WiFi ---
void connectWiFi() {
  if (WiFi.status() == WL_CONNECTED) return;

  Serial.print("Menghubungkan ke WiFi ");
  Serial.println(ssid);
  WiFi.begin(ssid, password);

  unsigned long startAttemptTime = millis();
  while (WiFi.status() != WL_CONNECTED && millis() - startAttemptTime < 15000) {
    Serial.print(".");
    delay(500);
  }

  if (WiFi.status() == WL_CONNECTED) {
    Serial.println("\nWiFi connected!");
    Serial.print("IP ESP32: ");
    Serial.println(WiFi.localIP());
  } else {
    Serial.println("\nGagal konek ke WiFi, coba lagi nanti...");
  }
}

void setup() {
  Serial.begin(115200);

  // Inisialisasi SPI dan RFID
  SPI.begin(18, 19, 23, 21); // SCK, MISO, MOSI, SS
  mfrc522.PCD_Init();
  delay(1000);
  
  Serial.println("Inisialisasi RFID Selesai");
  connectWiFi();
  Serial.println("Siap membaca kartu RFID...");
}

void loop() {
  connectWiFi();

  // Cek apakah ada kartu baru
  if (!mfrc522.PICC_IsNewCardPresent() || !mfrc522.PICC_ReadCardSerial()) return;

  // Baca UID kartu RFID
  String uid = "";
  for (byte i = 0; i < mfrc522.uid.size; i++) {
    uid += String(mfrc522.uid.uidByte[i] < 0x10 ? "0" : "");
    uid += String(mfrc522.uid.uidByte[i], HEX);
  }
  uid.toUpperCase();

  Serial.print("UID Kartu: ");
  Serial.println(uid);

  // Kirim data ke server (HTTP GET)
  String url = "http://" + String(host) + ":" + String(httpPort) +
               "/julpamaster/public/insert_rfid.php?nokartu=" + uid;

  Serial.println("Mengirim data ke server...");
  Serial.println("URL: " + url);

  HTTPClient http;
  http.begin(client, url);
  int httpCode = http.GET();

  if (httpCode > 0) {
    Serial.print("HTTP Response code: ");
    Serial.println(httpCode);
    String payload = http.getString();
    Serial.println("Server response: " + payload);
  } else {
    Serial.print("HTTP Request gagal, code: ");
    Serial.println(httpCode);
  }

  http.end();

  // Hentikan komunikasi RFID
  mfrc522.PICC_HaltA();
  mfrc522.PCD_StopCrypto1();

  Serial.println("Menunggu kartu berikutnya...\n");
  delay(2000);
}
