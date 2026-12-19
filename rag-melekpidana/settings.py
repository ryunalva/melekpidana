"""Konfigurasi chatbot MelekPidana (lokal)."""
from pathlib import Path
import os

BASE_DIR = Path(__file__).resolve().parent
DOCS_DIR = BASE_DIR / "docs"
DB_DIR = BASE_DIR / "chroma_data"
COLLECTION_NAME = "hukum_melekpidana"
OLLAMA_URL = os.environ.get("OLLAMA_URL", "http://127.0.0.1:11434").rstrip("/")
CHAT_MODEL = os.environ.get("OLLAMA_CHAT_MODEL", "qwen3:1.7b")
EMBED_MODEL = os.environ.get("OLLAMA_EMBED_MODEL", "embeddinggemma")
# 0 = paksa CPU (aman untuk laptop tanpa GPU kuat). Hapus nilai ini jika ada GPU.
NUM_GPU = int(os.environ.get("OLLAMA_NUM_GPU", "0"))
TOP_K = 5
MIN_SIMILARITY = 0.30  # ambang awal; uji dengan pertanyaan relevan dan tidak relevan
CHUNK_CHARS = 1400      # batas panjang satu potongan
CHUNK_OVERLAP = 160
RATE_LIMIT_PER_MIN = 10  # per alamat IP, hanya pengaman demo
