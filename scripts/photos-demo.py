"""Importe une photo Unsplash ou Pexels dans la démo (outil d'atelier, pas utilisé par les sites).

Télécharge la photo, la recadre au bon format, l'enregistre en WebP léger dans
plugins/socle-fonctions/demo/images/<nom>.webp et note son crédit dans credits.json.

Usage :
    python scripts/photos-demo.py chercher "heat pump outdoor unit"
    python scripts/photos-demo.py importer pac <id_photo> "unité extérieure de pompe à chaleur" [--ratio 4:3]
    python scripts/photos-demo.py pexels pac <id> "description" "Auteur" <adresse de la page> [--ratio 4:3] [--haut 0.5]

--haut : position verticale du recadrage (0 = garder le haut, 0.5 = centre, 1 = garder le bas).
--demo=feuillance : range la photo dans la démo paysagiste (demo/feuillance/images) au lieu de Cuivrance.

Clé : variable UNSPLASH_ACCESS_KEY (Access Key de l'application Unsplash).
Sans elle, l'en-tête d'authentification doit être ajouté par le réseau.
"""

import io
import json
import os
import sys
import urllib.parse
import urllib.request

from PIL import Image

RACINE = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
DEMOS = os.path.join(RACINE, "plugins", "socle-fonctions", "demo")
DOSSIER = os.path.join(DEMOS, "images")
CREDITS = os.path.join(DOSSIER, "credits.json")


def choisir_demo(demo):
    """Cuivrance (par défaut) range ses photos dans demo/images, les autres démos dans demo/<nom>/images."""
    global DOSSIER, CREDITS
    if demo and demo != "cuivrance":
        DOSSIER = os.path.join(DEMOS, demo, "images")
        os.makedirs(DOSSIER, exist_ok=True)
    CREDITS = os.path.join(DOSSIER, "credits.json")
UTM = "utm_source=socle_demo&utm_medium=referral"


def api(chemin):
    requete = urllib.request.Request("https://api.unsplash.com" + chemin, headers={"Accept-Version": "v1"})
    cle = os.environ.get("UNSPLASH_ACCESS_KEY")
    if cle:
        requete.add_header("Authorization", "Client-ID " + cle)
    with urllib.request.urlopen(requete, timeout=60) as reponse:
        return json.load(reponse)


def chercher(texte, page=1):
    q = urllib.parse.urlencode({"query": texte, "per_page": 30, "page": page, "orientation": "landscape", "content_filter": "high"})
    for p in api("/search/photos?" + q)["results"]:
        print(p["id"], p["width"], "x", p["height"], "|", p["user"]["name"], "|", (p.get("alt_description") or "")[:90])


def importer(nom, identifiant, description, ratio="4:3", largeur=1200, haut=0.5):
    photo = api("/photos/" + identifiant)
    suivi = urllib.parse.urlparse(photo["links"]["download_location"])
    api(suivi.path + "?" + suivi.query)  # Compteur de téléchargements exigé par les règles de l'API Unsplash.
    url = photo["urls"]["raw"] + "&" + urllib.parse.urlencode({"w": 2400, "fm": "jpg", "q": 90})
    enregistrer(nom, url, ratio, largeur, haut, {
        "description": description,
        "auteur": photo["user"]["name"],
        "lien_auteur": photo["user"]["links"]["html"] + "?" + UTM,
        "lien_photo": photo["links"]["html"],
        "source": "Unsplash",
    })


def importer_pexels(nom, identifiant, description, auteur, lien_photo, ratio="4:3", largeur=1200, haut=0.5):
    url = f"https://images.pexels.com/photos/{identifiant}/pexels-photo-{identifiant}.jpeg?auto=compress&cs=tinysrgb&w=2400"
    enregistrer(nom, url, ratio, largeur, haut, {
        "description": description,
        "auteur": auteur,
        "lien_photo": lien_photo,
        "source": "Pexels",
    })


def enregistrer(nom, url, ratio, largeur, haut, credit):
    with urllib.request.urlopen(urllib.request.Request(url, headers={"User-Agent": "socle-atelier"}), timeout=120) as reponse:
        image = Image.open(io.BytesIO(reponse.read())).convert("RGB")

    a, b = (int(x) for x in ratio.split(":"))
    l, h = image.size
    if l / h > a / b:
        nl = round(h * a / b)
        image = image.crop(((l - nl) // 2, 0, (l - nl) // 2 + nl, h))
    else:
        nh = round(l * b / a)
        haut_px = round((h - nh) * haut)
        image = image.crop((0, haut_px, l, haut_px + nh))
    image = image.resize((largeur, round(largeur * b / a)), Image.LANCZOS)
    image.save(os.path.join(DOSSIER, nom + ".webp"), "WEBP", quality=78, method=6)

    credits = json.load(open(CREDITS, encoding="utf-8")) if os.path.exists(CREDITS) else {}
    credits[nom] = credit
    with open(CREDITS, "w", encoding="utf-8") as f:
        json.dump(credits, f, ensure_ascii=False, indent="\t")
        f.write("\n")
    print(nom, "←", credit["lien_photo"], "par", credit["auteur"])


if __name__ == "__main__":
    if len(sys.argv) >= 3 and sys.argv[1] == "chercher":
        chercher(sys.argv[2], int(sys.argv[3]) if len(sys.argv) > 3 else 1)
    elif len(sys.argv) >= 5 and sys.argv[1] == "importer":
        options = dict(arg.lstrip("-").split("=", 1) for arg in sys.argv[5:])
        choisir_demo(options.get("demo"))
        importer(sys.argv[2], sys.argv[3], sys.argv[4], options.get("ratio", "4:3"), int(options.get("largeur", 1200)), float(options.get("haut", 0.5)))
    elif len(sys.argv) >= 7 and sys.argv[1] == "pexels":
        options = dict(arg.lstrip("-").split("=", 1) for arg in sys.argv[7:])
        choisir_demo(options.get("demo"))
        importer_pexels(*sys.argv[2:7], options.get("ratio", "4:3"), int(options.get("largeur", 1200)), float(options.get("haut", 0.5)))
    else:
        print(__doc__)
