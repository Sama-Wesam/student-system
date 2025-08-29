import React, { useState } from "react";

export default function StudentForm() {
  const [student, setStudent] = useState({
    name: "",
    id: "",
    stage: "",
    class: "",
    phone: "",
    whatsapp: ""
  });

  const handleChange = (e) => {
    setStudent({ ...student, [e.target.name]: e.target.value });
  };

  const handleSubmit = () => {
    alert(`تم حفظ بيانات الطالب: ${student.name}`);
    // هنا يتم إرسال البيانات للـBackend (Laravel API)
  };

  return (
    <div className="bg-white shadow-md rounded-xl p-4">
      <h2 className="text-xl font-bold mb-4">➕ إضافة / تعديل طالب</h2>
      <div className="flex flex-col gap-2">
        <input className="border p-2 rounded" name="name" placeholder="اسم الطالب" onChange={handleChange} />
        <input className="border p-2 rounded" name="id" placeholder="رقم الهوية" onChange={handleChange} />
        <input className="border p-2 rounded" name="stage" placeholder="المرحلة الدراسية" onChange={handleChange} />
        <input className="border p-2 rounded" name="class" placeholder="الصف / الشعبة" onChange={handleChange} />
        <input className="border p-2 rounded" name="phone" placeholder="رقم الجوال" onChange={handleChange} />
        <input className="border p-2 rounded" name="whatsapp" placeholder="رقم الواتس آب" onChange={handleChange} />
        <button onClick={handleSubmit} className="bg-blue-500 text-white p-2 rounded mt-2">
          💾 حفظ
        </button>
      </div>
    </div>
  );
}
