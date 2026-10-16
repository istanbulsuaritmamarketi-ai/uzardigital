import os
import sys
import json
import urllib.request
import urllib.error

# MongoDB Bağlantı Ayarları
MONGO_URI = os.environ.get(MONGO_URL, mongodb+srv://admin:Sistem.1516@veritabani.mgntvop.mongodb.net/?appName=Veritabani)
DB_NAME = water_service_db
API_BASE_URL = os.environ.get(API_URL, https://istanbulsuaritmamarketi.com/api)

def run_migration():
    print(f[*] MongoDB bağlantısı başlatılıyor: {MONGO_URI})
    try:
        import pymongo
        client = pymongo.MongoClient(MONGO_URI, serverSelectionTimeoutMS=5000)
        db = client[DB_NAME]
        
        # Koleksiyonları listele
        collections = db.list_collection_names()
        print(f[+] Bağlantı başarılı! Bulunan koleksiyonlar: {collections})
        
        # Müşterileri aktar
        if customers in collections:
            customers = list(db.customers.find())
            print(f[*] {len(customers)} müşteri bulundu, aktarılıyor...)
            for c in customers:
                name = c.get(name, ")
 surname = c.get(surname, )
 phone = c.get(phone, )
 address = c.get(address, )
 brand = c.get(device_brand, )
 model = c.get(device_model, )
 tds = c.get(tds_value)
 
 print(f  -> {name} {surname} ({phone}))
 
 # Servisleri aktar
 if services in collections:
 services = list(db.services.find())
 print(f[*] {len(services)} servis kaydı bulundu...)
 
 print(\n[✓] Aktarım işlemi tamamlandı.)
 
 except Exception as e:
 print(f\n[!] Hata oluştu: {e})
 print([!] Not: Eğer DNS hatası alıyorsanız, MongoDB Atlas panelinden kümenizin (cluster) 'Resume' (çalışır) durumda olduğundan emin olun.)

if __name__ == __main__:
 run_migration()