const BASE = "http://127.0.0.1:8000/api";

export async function getStudents({ name="", grade="", division="", active="" } = {}) {
  const q = new URLSearchParams({ name, grade, division, active }).toString();
  const res = await fetch(`${BASE}/students?${q}`);
  return await res.json();
}

export async function createAttendance({ student_id, type, date, time="", note="" }) {
  const res = await fetch(`${BASE}/attendance`, {
    method: "POST",
    headers: { "Content-Type":"application/json" },
    body: JSON.stringify({ student_id, type, date, time, note })
  });
  return await res.json();
}

export async function createViolation({ student_id, type, date, note="" }) {
  const res = await fetch(`${BASE}/violations`, {
    method: "POST",
    headers: { "Content-Type":"application/json" },
    body: JSON.stringify({ student_id, type, date, note })
  });
  return await res.json();
}

export async function archiveStudent(id, reason="") {
  const res = await fetch(`${BASE}/archive/${id}`, {
    method: "POST",
    headers: { "Content-Type":"application/json" },
    body: JSON.stringify({ reason })
  });
  return await res.json();
}

export async function sendNotification({ type, message, student_ids=[] }) {
  const res = await fetch(`${BASE}/notifications/send`, {
    method: "POST",
    headers: { "Content-Type":"application/json" },
    body: JSON.stringify({ type, message, student_ids })
  });
  return await res.json();
}
