import React from "react";
import StudentForm from "./components/StudentForm";
import StudentList from "./components/StudentList";
import Attendance from "./components/Attendance";
import Reports from "./components/Reports";
import Notifications from "./components/Notifications";
import Archive from "./components/Archive";
import Violations from "./components/Violations";

export default function App() {
  return (
    <div className="min-h-screen bg-gray-100 text-gray-900 p-6" dir="rtl">
      <h1 className="text-3xl font-bold text-center mb-6">
        🏫 نظام إدارة شؤون الطلاب
      </h1>

      <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
        <StudentForm />
        <StudentList />
        <Attendance />
        <Reports />
        <Notifications />
        <Archive />
        <Violations />
      </div>
    </div>
  );
}
