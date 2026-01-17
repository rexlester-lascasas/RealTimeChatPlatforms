import { createRouter, createWebHistory } from 'vue-router'
import LoginPage from "../auth/login.vue";

import notFound  from "../notFound.vue";
import landingPage from "../landingPage.vue";
import register from "../auth/register.vue";




const routes = [

   {
    path:  '/login',
    name: "LoginPage",
    component : LoginPage

   },

   {
    path: '/register',
    name: "RegisterPage",
    component: register,

   },

   {
    path: '/',
    name: "LandingPage",
    component: landingPage,

   },

   {

    path: "/:pathMatch(.*)",
        name: "NotFound",
        component: notFound,


   }










    
];


const router = createRouter({
  history: createWebHistory(),
  routes,
});
export default router;



