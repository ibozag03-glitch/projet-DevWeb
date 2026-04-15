import { useState } from "react";

export default function SearchModal({ onClose }) {

  const [query, setQuery] = useState("");

  const users = ["Alice", "Bob", "Charlie", "David"];

  const filtered = users.filter(u =>
    u.toLowerCase().includes(query.toLowerCase())
  );

  return (
    <div className="fixed inset-0 bg-black/70 flex items-center justify-center">

      <div className="bg-[#202c33] p-4 rounded-xl w-80">

        <div className="flex justify-between mb-3">
          <h2 className="font-bold">Rechercher</h2>
          <button onClick={onClose}>✕</button>
        </div>

        <input
          value={query}
          onChange={(e) => setQuery(e.target.value)}
          placeholder="Utilisateur..."
          className="w-full p-2 bg-[#111b21] rounded text-white"
        />

        <div className="mt-3 space-y-2">

          {filtered.map((u, i) => (
            <div
              key={i}
              className="p-2 hover:bg-[#2a3942] rounded cursor-pointer"
            >
              👤 {u}
            </div>
          ))}

        </div>

      </div>

    </div>
  );
}