import React, { useState } from "react";

const grades = {
  "الأول": ["شعبة 1", "شعبة 2"],
  "الثاني": ["شعبة 1", "شعبة 2"],
  "الثالث": ["شعبة 1", "شعبة 2"],
  "الرابع": ["شعبة 1", "شعبة 2"],
  "الخامس": ["شعبة 1", "شعبة 2"],
  "السادس": ["شعبة 1", "شعبة 2"]
};

export default function Reports() {
  const [selectedGrade, setSelectedGrade] = useState("");
  const [selectedClass, setSelectedClass] = useState("");

  return (
    <div className="bg-white shadow-md rounded-xl p-4">
      <h2 className="text-xl font-bold mb-4">📊 كشوفات الطلاب</h2>

      <select
        className="border p-2 rounded w-full mb-2"
        onChange={(e) => setSelectedGrade(e.target.value)}
      >
        <option value="">اختر المرحلة الدراسية</option>
        {Object.keys(grades).map((g, i) => (
          <option key={i} value={g}>{g}</option>
        ))}
      </select>

      {selectedGrade && (
        <select
          className="border p-2 rounded w-full mb-2"
          onChange={(e) => setSelectedClass(e.target.value)}
        >
          <option value="">اختر الشعبة</option>
          {grades[selectedGrade].map((c, i) => (
            <option key={i} value={c}>{c}</option>
          ))}
        </select>
      )}

      {selectedClass && (
        <div className="p-3 bg-gray-50 rounded mt-3">
          <p className="font-semibold">📄 كشف {selectedGrade} - {selectedClass}</p>
          <ul className="list-disc pr-5">
            <li>طالب 1</li>
            <li>طالب 2</li>
            <li>طالب 3</li>
          </ul>
        </div>
      )}
    </div>
  );
}
