<template>
  <div class="container p-4">
    <h2 class="text-2xl font-bold mb-4">📚 إدارة الطلاب</h2>

    <!-- البحث -->
    <input v-model="search" type="text" placeholder="ابحث عن طالب..." 
           class="border p-2 rounded w-full mb-4" />

    <!-- جدول الطلاب -->
    <table class="table-auto border-collapse border border-gray-400 w-full text-right">
      <thead>
        <tr class="bg-gray-200">
          <th class="border p-2">#</th>
          <th class="border p-2">الاسم الكامل</th>
          <th class="border p-2">الصف</th>
          <th class="border p-2">الشعبة</th>
          <th class="border p-2">إجراءات</th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="(student, index) in filteredStudents" :key="student.id">
          <td class="border p-2">{{ index + 1 }}</td>
          <td class="border p-2">{{ student.full_name }}</td>
          <td class="border p-2">{{ student.grade }}</td>
          <td class="border p-2">{{ student.class }}</td>
          <td class="border p-2">
            <button @click="notifyParent(student)" 
                    class="bg-green-500 text-white px-3 py-1 rounded">
              إشعار ولي الأمر
            </button>
          </td>
        </tr>
      </tbody>
    </table>

    <!-- إضافة طالب جديد -->
    <div class="mt-6">
      <h3 class="text-xl font-semibold mb-2">➕ إضافة طالب</h3>
      <input v-model="newStudent.full_name" type="text" placeholder="الاسم الكامل"
             class="border p-2 rounded w-full mb-2" />
      <input v-model="newStudent.grade" type="text" placeholder="الصف"
             class="border p-2 rounded w-full mb-2" />
      <input v-model="newStudent.class" type="text" placeholder="الشعبة"
             class="border p-2 rounded w-full mb-2" />
      <button @click="addStudent" 
              class="bg-blue-500 text-white px-4 py-2 rounded">
        حفظ
      </button>
    </div>
  </div>
</template>

<script>
import axios from 'axios';

export default {
  data() {
    return {
      students: [],
      search: "",
      newStudent: { full_name: "", grade: "", class: "" }
    }
  },
  computed: {
    filteredStudents() {
      return this.students.filter(s => 
        s.full_name.toLowerCase().includes(this.search.toLowerCase())
      );
    }
  },
  methods: {
    async getStudents() {
      let res = await axios.get("/api/students");
      this.students = res.data;
    },
    async addStudent() {
      if (!this.newStudent.full_name) return alert("الاسم مطلوب");
      let res = await axios.post("/api/students", this.newStudent);
      this.students.push(res.data);
      this.newStudent = { full_name: "", grade: "", class: "" };
    },
    notifyParent(student) {
      alert(`📩 تم إرسال إشعار لولي أمر: ${student.full_name}`);
      // يمكن ربطه مع API SMS/WhatsApp لاحقًا
    }
  },
  mounted() {
    this.getStudents();
  }
}
</script>

<style scoped>
.container {
  direction: rtl;
  font-family: "Tahoma", sans-serif;
}
</style>