import { useState } from "react";

export default function ChatList({ onSelectChat }) {

  const [active, setActive] = useState(null);

  const chats = [
    { id: 1, name: "Alice", last: "Salut 👋" },
    { id: 2, name: "Bob", last: "On parle ?" },
    { id: 3, name: "Charlie", last: "Ok 👍" }
  ];

  return (
    <div className="h-full overflow-y-auto">

      {chats.map(chat => (
        <div
          key={chat.id}
          onClick={() => {
            setActive(chat.id);
            onSelectChat(chat);
          }}
          className={`flex items-center gap-3 p-4 cursor-pointer hover:bg-[#2a3942] ${
            active === chat.id ? "bg-[#2a3942]" : ""
          }`}
        >

          <div className="w-10 h-10 bg-green-500 rounded-full flex items-center justify-center">
            {chat.name[0]}
          </div>

          <div>
            <p className="font-semibold">{chat.name}</p>
            <p className="text-sm text-gray-400">{chat.last}</p>
          </div>

        </div>
      ))}

    </div>
  );
}