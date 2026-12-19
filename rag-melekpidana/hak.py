def tambah_hak(matches, collection, embed):
    """3 sumber utama + 1 sumber hak tersangka + 1 sumber hak korban."""
    hasil = matches[:3]
    for tanya in ("hak tersangka dan terdakwa", "hak korban tindak pidana"):
        r = collection.query(query_embeddings=[embed([tanya])[0]], n_results=1,
                             include=["documents", "metadatas", "distances"])
        isi, meta = r["documents"][0][0], r["metadatas"][0][0]
        if any(m["text"] == isi for m in hasil):
            continue
        sim = 1.0 - float(r["distances"][0][0])
        label = f"{meta.get('source', '')}, {meta.get('pasal', '')}"
        hasil.append({"label": label, "text": isi, "sim_raw": sim, "similarity": round(sim, 3)})
    return hasil