import { useState } from "react";
import ChatList from "../components/Chatlist";
import ChatBox from "../components/Chatbox";
import SearchModal from "../components/SearchModal";
import Navlinks from "../components/Navlinks";

export default function ChatPage() {

  const [selectedChat, setSelectedChat] = useState(null);
  const [showSearch, setShowSearch] = useState(false);

  return (
    <div className="h-screen flex flex-col bg-[#0b141a] text-white">

      {/* TOP BAR */}
      <Navlinks onSearch={() => setShowSearch(true)} />

      <div className="flex flex-1 overflow-hidden">

        {/* LEFT */}
        <div className="w-1/3 bg-[#111b21] border-r border-gray-800">
          <ChatList onSelectChat={setSelectedChat} />
        </div>

        {/* RIGHT */}
        <div className="flex-1">
          <ChatBox chat={selectedChat} />
        </div>

      </div>

      {showSearch && (
        <SearchModal onClose={() => setShowSearch(false)} />
      )}

    </div>
  );
}