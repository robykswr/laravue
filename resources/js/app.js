import { createApp } from "vue";
import "bootstrap/dist/css/bootstrap.min.css";
import notesView from "./pages/notesView.vue";

const app = createApp({});
app.component('notes-view',notesView);
app.mount('#app');