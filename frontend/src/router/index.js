import { createRouter, createWebHistory } from 'vue-router'
import ApiView from '@/views/docs/ApiView.vue'
import Introduction from '@/views/docs/Introduction.vue'
import GetUsers from '@/views/docs/users/GetUsers.vue'
import HomeView from '@/views/HomeView.vue'
import CreateUser from '@/views/docs/users/CreateUser.vue'
import PutUser from '@/views/docs/users/PutUser.vue'
import PatchUser from '@/views/docs/users/PatchUser.vue'
import DeleteUser from '@/views/docs/users/DeleteUser.vue'
import GetBook from '@/views/docs/books/GetBook.vue'
import CreateBook from '@/views/docs/books/CreateBook.vue'
import UpdateBook from '@/views/docs/books/UpdateBook.vue'
import PatchBook from '@/views/docs/books/PatchBook.vue'
import DeleteBook from '@/views/docs/books/DeleteBook.vue'
import GetBooks from '@/views/docs/books/GetBooks.vue'
import GetUser from '@/views/docs/users/GetUser.vue'
import GetCategories from '@/views/docs/categories/GetCategories.vue'
import GetCategory from '@/views/docs/categories/GetCategory.vue'
import CreateCategory from '@/views/docs/categories/CreateCategory.vue'
import UpdateCategory from '@/views/docs/categories/UpdateCategory.vue'
import PatchCategory from '@/views/docs/categories/PatchCategory.vue'
import DeleteCategory from '@/views/docs/categories/DeleteCategory.vue'
import GetReservations from '@/views/docs/reservations/GetReservations.vue'
import GetReservation from '@/views/docs/reservations/GetReservation.vue'
import CreateReservation from '@/views/docs/reservations/CreateReservation.vue'
import UpdateReservation from '@/views/docs/reservations/UpdateReservation.vue'
import PatchReservation from '@/views/docs/reservations/PatchReservation.vue'
import DeleteReservation from '@/views/docs/reservations/DeleteReservation.vue'
import DeleteRecords from '@/views/docs/records/DeleteRecords.vue'
import CreateRecords from '@/views/docs/records/CreateRecords.vue'
import GetRecords from '@/views/docs/records/GetRecords.vue'
import GetRecord from '@/views/docs/records/GetRecord.vue'
import UpdateRecord from '@/views/docs/records/UpdateRecord.vue'
import PatchRecord from '@/views/docs/records/PatchRecord.vue'
const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes: [
    { path: '/',        name: 'home',   component: HomeView},
    { path: '/overview',    name: 'overview',   component: ApiView},
    { path: '/introduction', name: 'introduction', component: Introduction},

    // Users
    { path: '/get-users', name: 'get-users', component: GetUsers},
    { path: '/get-user', name: 'get-user', component: GetUser},
    { path: '/create-user', name: 'create-user', component: CreateUser},
    { path: '/update-user-full', name: 'update-user-full', component: PutUser},
    { path: '/update-user-partial', name: 'update-user-partial', component: PatchUser},
    { path: '/delete-user', name: 'delete-user', component: DeleteUser},

    // Books
    { path: '/get-books', name: 'books', component: GetBooks},
    { path: '/get-book', name: 'get-book', component: GetBook},
    { path: '/create-book', name: 'create-book', component: CreateBook},
    { path: '/update-book', name: 'update-book', component: UpdateBook},
    { path: '/patch-book', name: 'patch-book', component: PatchBook},
    { path: '/delete-book', name: 'delete-book', component: DeleteBook},

    // Categories
    { path: '/get-categories', name: 'categories', component: GetCategories},
    { path: '/get-category', name: 'get-category', component: GetCategory},
    { path: '/create-category', name: 'create-category', component: CreateCategory},
    { path: '/update-category', name: 'update-category', component: UpdateCategory},
    { path: '/patch-category', name: 'patch-category', component: PatchCategory},
    { path: '/delete-category', name: 'delete-category', component: DeleteCategory},

    // Borrow Records
    { path: '/get-borrow-records', name: 'borrow-records', component: GetRecords},
    { path: '/get-borrow-record', name: 'get-borrow-record', component: GetRecord},
    { path: '/create-borrow-record', name: 'create-borrow-record', component: CreateRecords},
    { path: '/update-borrow-record', name: 'update-borrow-record', component: UpdateRecord},
    { path: '/patch-borrow-record', name: 'patch-borrow-record', component: PatchRecord},
    { path: '/delete-borrow-record', name: 'delete-borrow-record', component: DeleteRecords},

    // Reservations
    { path: '/get-reservations', name: 'reservations', component: GetReservations},
    { path: '/get-reservation', name: 'get-reservation', component: GetReservation},
    { path: '/create-reservation', name: 'create-reservation', component: CreateReservation},
    { path: '/update-reservation', name: 'update-reservation', component: UpdateReservation},
    { path: '/patch-reservation', name: 'update-reservation-partial', component: PatchReservation},
    { path: '/delete-reservation', name: 'delete-reservation', component: DeleteReservation},


    {
      path: '/about',
      name: 'about',
      component: () => import('../views/AboutView.vue'),
    },
  ],
})

export default router
