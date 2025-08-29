import React, { useState } from "react";

export default function Attendance() {
  const [studentName, setStudentName] = useState("");
  const [status, setStatus] = useState("تأخر");
  const [records, setRecords] = useState([]);

  const handleSubmit = () => {
    if (!studentName) return alert("الرجاء إدخال اسم الطالب");

    const newRecord = {
      name: studentName,
      status,
      date: new Date().toLocaleDateString(),
      time: new Date().toLocaleTimeString()
    };
    setRecords([...records, newRecord]);
    setStudentName("");
  };

  return (
    <div className="bg-white shadow-md rounded-xl p-4">
      <h2 className="text-xl font-bold mb-4">📅 تسجيل الحضور / الغياب</h2>
      <input
        className="border p-2 rounded w-full mb-2"
        placeholder="اسم الطالب"
        value={studentName}
        onChange={(e) => setStudentName(e.target.value)}
      />
      <select
        className="border p-2 rounded w-full mb-2"
        value={status}
        onChange={(e) => setStatus(e.target.value)}
      >
        <option value="غياب">غياب</option>
        <option value="تأخر">تأخر</option>
      </select>
      <button
        onClick={handleSubmit}
        className="bg-green-500 text-white p-2 rounded w-full"
      >
        ✅ تسجيل
      </button>

      <ul className="mt-4 divide-y">
        {records.map((r, i) => (
          <li key={i} className="p-2">
            {r.name} - {r.status} - {r.date} {r.time}
          </li>
        ))}
      </ul>
    </div>
  );
}
