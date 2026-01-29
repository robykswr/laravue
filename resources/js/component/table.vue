<template>
    <div>
        <div>
            <form class="form pt-4">
                
                <div class="col-12">
                    <label for="">Title</label>
                     <input type="hidden" v-model="notesId" />
                    <input type="text" v-model="title" class="form-control">
                </div>
                <div class="col-12 mt-2">
                    <label for="">content</label>
                    <input type="text" v-model="content" class="form-control">
                </div>

                <div class="mt-3">
                    <div v-if="notesId == ''">
                        <Buttons @click="addData" :class="'btn btn-primary btn-sm'" :title="'add Data'"></Buttons> 
                       
                    </div>
                    <div v-else>
                        <Buttons @click="updateData" :class="'btn btn-primary btn-sm'" :title="'Edit Data'"></Buttons> 
                    </div>
                </div>
            </form>
        </div>
        <table class="table">
            <thead>
                <tr>
                    <th>no</th>
                    <th>title</th>
                    <th>content</th>
                    <th>action</th>
                </tr>
            </thead>
            <tbody v-for="datas in data" :key="datas.id">
                <tr>
                    <td>{{ datas.id  }}</td>
                    <td>{{ datas.title }}</td>
                    <td>{{ datas.content  }}</td>
                    <td>
                        <Buttons @click="edit(datas.id)" :class="'btn btn-warning btn-sm'" :title="'edit'"></Buttons>
                        <Buttons @click="deletes(datas.id)" :class="'btn btn-danger btn-sm'" :title="'delete'"></Buttons>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</template>
<script setup>
import axios from 'axios';
import { onMounted, ref, watch } from 'vue';
import Buttons from './buttons.vue';

const data = ref([]);
const notesId = ref('');
const title = ref('');
const content = ref('');
// const prop = defineEmits(['formedit'])

onMounted(()=>
    {
        getdata();
    }
);

const getdata = () => {

    axios.get('http://127.0.0.1:8000/api/notes').then(res => {
         data.value = res.data
     })
}

function addData() {
    axios.post('http://127.0.0.1:8000/api/notes',
        {
            title : title.value,
            content : content.value
        }
    ).then(res => {
        getdata();
        console.log(res)
    }).catch(err =>{
        console.log(err)
    });
}

const edit = (id) => {
     axios.get('http://127.0.0.1:8000/api/notes/'+id).then(res=>{
       const datas = res.data;
       notesId.value = datas.id;
       title.value = datas.title;
       content.value =datas.content;

       
     })
}

const updateData = () => {
    var id = notesId.value
    axios.put('http://127.0.0.1:8000/api/notes/'+id,
        {
            title: title.value,
            content: content.value
        }
    ).then(res=>{
      getdata();
       
     })
}

const deletes = (id) => {
    confirm('apakah anda yakin ingin menghapus ? ')
 axios.delete('http://127.0.0.1:8000/api/notes/'+id).then(res => {
    console .log('delete');
    getdata();
 });
}
</script>