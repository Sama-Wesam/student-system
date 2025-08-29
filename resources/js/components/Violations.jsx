import React, { useState } from "react";

export default function Violations() {
  const [student, setStudent] = useState("");
  const [violation, setViolation] = useState("");
  const [records, setRecords] = useState([]);

  const handleSubmit = () => {
    if (!student || !violation) return alert("أدخل البيانات كاملة");
    setRecords([...records, { student, violation, date: new Date().toLocaleDateString() }]);
    setStudent("");
    setViolation("");
  };

  return (
    <div className="bg-white shadow-md rounded-xl p-4">
      <h2 className="text-xl font-bold mb-4">⚠️ المخالفات السلوكية والتعليمية</h2>
      <input
        className="border p-2 rounded w-full mb-2"
        placeholder="اسم الطالب"
        value={student}
        onChange={(e) => setStudent(e.target.value)}
      />
      <input
        className="border p-2 rounded w-full mb-2"
        placeholder="نوع المخالفة"
        value={violation}
        onChange={(e) => setViolation(e.target.value)}
      />
      <button
        onClick={handleSubmit}
        className="bg-red-600 text-white p-2 rounded w-full"
      >
        🚨 تسجيل مخالفة
      </button>

      <ul className="mt-4 divide-y">
        {records.map((r, i) => (
          <li key={i} className="p-2">
            {r.student} - {r.violation} - {r.date}
          </li>
        ))}
      </ul>
    </div>
  );
}
