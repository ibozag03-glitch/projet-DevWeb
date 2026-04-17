import { useEffect, useState } from "react";

export default function ChatBox({ chat }) {

  const [messages, setMessages] = useState([]);
  const [input, setInput] = useState("");

  // 🔥 récupérer les messages quand un chat est sélectionné
  useEffect(() => {
    if (!chat) return;

    fetch("http://10.5.22.194/projet-DevWeb/FindIt/api/getMessages.php")
      .then(res => res.json())
      .then(data => setMessages(data))
      .catch(err => console.error(err));
  }, [chat]);

  // 🔥 envoyer message
  const sendMessage = () => {
    if (!input.trim()) return;

    fetch("http://10.5.22.194/projet-DevWeb/FindIt/api/sendMessage.php", {
      method: "POST",
      headers: {
        "Content-Type": "application/json"
      },
      body: JSON.stringify({
        user_id: 1, // temporaire
        message: input
      })
    })
    .then(res => res.json())
    .then(() => {
      return fetch("http://10.5.22.194/projet-DevWeb/FindIt/api/getMessages.php");
    })
    .then(res => res.json())
    .then(data => {
      setMessages(data);
      setInput("");
    });
  };

  // 🔥 SI AUCUN CHAT SÉLECTIONNÉ
  if (!chat) {
    return (
      <div className="flex-1 flex items-center justify-center bg-[#0b141a] text-gray-400 text-lg">
        💬 Aucune conversation sélectionnée
      </div>
    );
  }

  return (
    <div className="h-full flex flex-col bg-[#0b141a]">

      {/* HEADER */}
      <div className="p-4 border-b border-gray-800 text-white font-semibold">
        {chat.name}
      </div>

      {/* MESSAGES */}
      <div className="flex-1 overflow-y-auto p-4 space-y-2">

        {messages.length === 0 && (
          <div className="text-gray-500 text-center mt-10">
            Aucun message pour cette conversation
          </div>
        )}

        {messages.map((msg, index) => (
          <div
            key={index}
            className={`max-w-xs px-4 py-2 rounded-xl text-sm ${
              msg.id_users == 1
                ? "bg-green-500 text-white ml-auto"
                : "bg-gray-700 text-white"
            }`}
          >
            {msg.contenu}
          </div>
        ))}

      </div>

      {/* INPUT */}
      <div className="p-4 flex gap-2 border-t border-gray-800">

        <input
          type="text"
          placeholder="Écrire un message..."
          value={input}
          onChange={(e) => setInput(e.target.value)}
          className="flex-1 px-4 py-2 rounded-full bg-gray-800 text-white outline-none placeholder-gray-400"
        />

        <button
          onClick={sendMessage}
          className="bg-green-500 hover:bg-green-600 px-4 py-2 rounded-full text-white text-xl"
        >
          ➤
        </button>

      </div>

    </div>
  );
}