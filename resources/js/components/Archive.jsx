import React, { useState } from "react";

export default function Archive() {
  const [archived, setArchived] = useState([]);
  const [student, setStudent] = useState("");

  const handleArchive = () => {
    if (!student) return alert("ادخل اسم الطالب");
    setArchived([...archived, { name: student, date: new Date().toLocaleDateString() }]);
    setStudent("");
  };

  return (
    <div className="bg-white shadow-md rounded-xl p-4">
      <h2 className="text-xl font-bold mb-4">📦 أرشيف الطلاب</h2>
      <input
        className="border p-2 rounded w-full mb-2"
        placeholder="اسم الطالب"
        value={student}
        onChange={(e) => setStudent(e.target.value)}
      />
      <button
        onClick={handleArchive}
        className="bg-gray-600 text-white p-2 rounded w-full"
      >
        🗂️ أرشفة
      </button>

      <ul className="mt-4 divide-y">
        {archived.map((s, i) => (
          <li key={i} className="p-2">
            {s.name} - مؤرشف بتاريخ {s.date}
          </li>
        ))}
      </ul>
    </div>
  );
}
