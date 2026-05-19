let currentPosition = 0;
const books = document.getElementById('books');
const bookWidth = 170; // عرض كل كتاب + الـ gap تقريبي
const visibleBooks = 4; // عدد الكتب اللي تظهر بالشاشة
const totalBooks = books.children.length;
const maxScrolls = Math.ceil(totalBooks / visibleBooks) - 1;

function nextBooks() {
  if (currentPosition === 0) {
    books.style.transform = 'translateX(-600px)';
    currentPosition = 1;
  } else {
    books.style.transform = 'translateX(0)';
    currentPosition = 0;
  }
}