
import { Routes, Route } from "react-router-dom";
import Homepage from "./pages/Homepage";

import ChatPage from "./pages/ChatPage";


export default function App() {
  return (
    <Routes>
      <Route path="/" element={<Homepage />} />
      <Route path="/chat" element={<ChatPage />} />
     
    </Routes>
  )
}