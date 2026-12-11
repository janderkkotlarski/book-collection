<script setup lang="ts">
import { ref, computed } from 'vue';
import { useRoute } from 'vue-router';
import { bookStore} from '../store';
import { authorStore } from '../../authors/store';
import { Review, reviewStore } from '../../reviews/store';

import { useRouter } from 'vue-router';

const router = useRouter();

import Form from '../../reviews/components/Form.vue';

const route = useRoute();

const bookId = Number(route.params.id);

const review = ref({
    book_id: bookId,
    text: ''
});

const handleSubmit = async (data: Review) => {
    await reviewStore.actions.create(data);
   // TODO: kun je het ook zo maken dat door reactivity de nieuwe review automatisch op de pagina 
   // verschijnt zonder dat je de router hoeft aan te roepen?
    router.push({name: 'books.show'});
};

// Import data for the bookstore
bookStore.actions.getAll();

const book = bookStore.getters.byId(bookId);

// TODO: ik zou de actions eenmalig in de App.vue gebruiken zodat je in 1 keer alle data van de backend ophaalt. 
// Op de pagina's kun je dan getters gebruiken om het specifieke item op te vragen
//// Heb ik geprobeerd, daardoor gaat de error message en de error bag niet geleegd worden na het doorschakelen naar
//// een andere pagina, de action refreshes legen en verversen de hele error reutemeteut als minstens een ervan elke keer aangeroepen worden.
authorStore.actions.getAll();

reviewStore.actions.getAll();

const reviews = reviewStore.getters.all;

const bookReviews = computed(() => {
   return Object.values(reviews.value).filter((review) => review.book_id === bookId);
});

const deleteReview = async (id: number) => {
    await reviewStore.actions.delete(id);
};
</script>

<template>
   <div>
      <b>[Titel]</b>
      <br />
      {{ book.title }}
   </div>
      <br />
   <div>
      <b>[Auteur]</b>
      <br />
      <!-- Deploy this here in order to adhere to asynchronous data import -->
      <!-- book.author_id is not loaded when book is declared due to data promises -->
      {{ authorStore.getters.byId(book.author_id).value.name }}
   </div>
   <br />
   <div>
      <b>[Samenvatting]</b>
      <br />
      {{ book.summary }}
   </div>
   <br />
   <table>
      <tr>
         <th></th>
         <th>Beoordelingen</th>
         <th></th>
      </tr>
      <tr v-for="review in bookReviews" :key="review.id">
         <td>-</td>
         <td>{{ review.text }}</td>
         <td><RouterLink :to="{ name: 'reviews.edit', params: { id: review.id } }">Bewerk</RouterLink></td>
         <td><button @click="deleteReview(review.id)">Verwijder</button></td>
      </tr> 
   </table>
   <br />
   <div>
        <h2>Nieuw beoordeling toevoegen</h2>
        <Form :review="review" @submit="handleSubmit" />
   </div>
</template>