
import { Routes, Route } from "react-router-dom";
import Homepage from "./pages/Homepage";
import Register from "./pages/register";
import Login from "./pages/login";
import ChatPage from "./pages/ChatPage";


export default function App() {
  return (
    <Routes>
      <Route path="/" element={<Homepage />} />
      <Route path="/Login" element={<Login />} />
      <Route path="/Register" element={<Register />} />
      <Route path="/ChatPage" element={<ChatPage />} />
     
    </Routes>
  )
}