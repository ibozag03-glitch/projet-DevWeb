export default function Navlinks({ onSearch }) {
  return (
    <div className="flex items-center justify-between px-4 py-3 bg-[#202c33] border-b border-gray-800">

      <h1 className="font-bold text-lg">FindIt 💬</h1>

      <div className="flex items-center gap-4">

        <button
          onClick={onSearch}
          className="text-xl hover:text-green-400"
        >
          🔍
        </button>

        <div className="w-8 h-8 bg-green-500 rounded-full flex items-center justify-center">
          U
        </div>

      </div>
    </div>
  );
}