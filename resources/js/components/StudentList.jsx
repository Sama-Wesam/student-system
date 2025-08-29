import React, { useState } from "react";

const students = [
  { name: "الياس سامي صالح الحامد", id: "101", class: "الأول/1" },
  { name: "باسل نايف فاطم المطيري", id: "102", class: "الأول/1" },
  { name: "ابراهيم عبد الله ابراهيم الصريخ", id: "201", class: "الأول/2" },
  // ← يمكنك تحميل باقي القائمة من الـBackend
];

export default function StudentList() {
  const [search, setSearch] = useState("");

  const filtered = students.filter(s => s.name.includes(search));

  return (
    <div className="bg-white shadow-md rounded-xl p-4">
      <h2 className="text-xl font-bold mb-4">👨‍🎓 قائمة الطلاب</h2>
      <input
        className="border p-2 rounded w-full mb-3"
        placeholder="ابحث باسم الطالب..."
        onChange={(e) => setSearch(e.target.value)}
      />
      <ul className="divide-y">
        {filtered.map((s, i) => (
          <li key={i} className="p-2">
            {s.name} - {s.class}
          </li>
        ))}
      </ul>
    </div>
  );
}
