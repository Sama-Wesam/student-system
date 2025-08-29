import React, { useState } from "react";

export default function Notifications() {
  const [message, setMessage] = useState("");

  const sendNotification = (type) => {
    alert(`📩 تم إرسال إشعار (${type}) بنجاح!\nالنص: ${message}`);
    setMessage("");
  };

  return (
    <div className="bg-white shadow-md rounded-xl p-4">
      <h2 className="text-xl font-bold mb-4">📲 الإشعارات (SMS)</h2>
      <textarea
        className="border p-2 rounded w-full mb-2"
        placeholder="اكتب نص الرسالة..."
        value={message}
        onChange={(e) => setMessage(e.target.value)}
      ></textarea>
      <div className="flex gap-2">
        <button
          onClick={() => sendNotification("غياب")}
          className="bg-red-500 text-white p-2 rounded flex-1"
        >
          🚫 إشعار غياب
        </button>
        <button
          onClick={() => sendNotification("تأخر")}
          className="bg-yellow-500 text-white p-2 rounded flex-1"
        >
          ⏰ إشعار تأخير
        </button>
      </div>
      <button
        onClick={() => sendNotification("رسالة عامة")}
        className="bg-blue-500 text-white p-2 rounded w-full mt-2"
      >
        📢 رسالة عامة لجميع الطلاب
      </button>
    </div>
  );
}
