import { useEffect, useState } from "react";
import bg from "../assets/bg.jpeg";

export default function Chatbox({ chat }) {

  const [messages, setMessages] = useState([]);
  const [input, setInput] = useState("");

  // 🔄 récupérer messages
  useEffect(() => {
    if (!chat) return;

    fetch("http://localhost/projet-DevWeb/FindIt/api/getMessages.php")
      .then(res => res.json())
      .then(data => setMessages(data))
      .catch(err => console.error(err));
  }, [chat]);

  // 📤 envoyer message
  const sendMessage = () => {
    if (!input.trim()) return;

    fetch("http://localhost/projet-DevWeb/FindIt/api/sendMessage.php", {
      method: "POST",
      headers: {
        "Content-Type": "application/json"
      },
      body: JSON.stringify({
        user_id: 1,
        message: input
      })
    })
    .then(res => res.json())
    .then(() => fetch("http://localhost/projet-DevWeb/FindIt/api/getMessages.php"))
    .then(res => res.json())
    .then(data => {
      setMessages(data);
      setInput("");
    });
  };

  //  AUCUNE CONVERSATION 
  if (!chat) {
    return (
      <div className="flex-1 flex flex-col items-center justify-center bg-[#0b141a] text-gray-400">

        <div className="text-6xl mb-4">💬</div>

        <h2 className="text-xl font-semibold mb-2">
          Aucune conversation sélectionnée
        </h2>

        <p className="text-sm text-gray-500 text-center max-w-xs">
          Sélectionnez une discussion pour commencer à échanger des messages
        </p>

      </div>
    );
  }

  return (
    <div
      className="h-full flex flex-col text-white"
      style={{
        backgroundImage: `url(${bg})`,
        backgroundSize: "cover"
      }}
    >

      {/* HEADER */}
      <div className="p-4 border-b border-gray-800 bg-[#202c33] font-semibold">
        {chat.name}
      </div>

      {/* MESSAGES */}
      <div className="flex-1 overflow-y-auto p-4 space-y-2">

        {messages.length === 0 && (
          <div className="text-gray-400 text-center mt-10">
            Aucun message pour cette conversation
          </div>
        )}

        {messages.map((msg, index) => (
          <div
            key={index}
            className={`flex ${
              msg.id_users == 1 ? "justify-end" : "justify-start"
            }`}
          >
            <div
              className={`max-w-xs px-4 py-2 rounded-2xl text-sm shadow ${
                msg.id_users == 1
                  ? "bg-green-500"
                  : "bg-[#202c33]"
              }`}
            >
              {msg.contenu}
            </div>
          </div>
        ))}

      </div>

      {/* INPUT */}
      <div className="p-3 flex items-center gap-2 bg-[#202c33]">

        {/* INPUT TEXTE */}
        <input
          type="text"
          placeholder="Écrire un message..."
          value={input}
          onChange={(e) => setInput(e.target.value)}
          className="flex-1 px-4 py-2 rounded-full bg-[#2a3942] text-white outline-none placeholder-gray-400"
        />

        {/* BOUTON ENVOYER */}
        <button
          onClick={sendMessage}
          className="bg-green-500 hover:bg-green-600 w-10 h-10 flex items-center justify-center rounded-full text-white text-lg transition"
        >
          ➤
        </button>

      </div>

    </div>
  );
}