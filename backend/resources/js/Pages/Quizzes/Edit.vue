<script setup>
import { ref } from 'vue';
import axios from 'axios';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import DangerButton from '@/Components/DangerButton.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
    course: {
        type: Object,
        required: true,
    },
    quiz: {
        type: Object,
        required: true,
    },
    lessons: {
        type: Array,
        default: () => [],
    },
});

const form = useForm({
    title: props.quiz.title ?? '',
    description: props.quiz.description ?? '',
    lesson_id: props.quiz.lesson_id ?? '',
    passing_score: props.quiz.passing_score ?? 70,
});

const newQuestion = ref({
    question_text: '',
    type: 'multiple_choice',
    options: [''],
    points: 1,
    correct_answer: '',
});

const questions = ref(props.quiz.questions ?? []);

const addOption = () => {
    newQuestion.value.options.push('');
};

const removeOption = (index) => {
    newQuestion.value.options.splice(index, 1);
};

const addQuestion = async () => {
    const payload = {
        question_text: newQuestion.value.question_text,
        type: newQuestion.value.type,
        points: newQuestion.value.points,
    };

    if (newQuestion.value.type === 'multiple_choice') {
        payload.options = newQuestion.value.options.filter(o => o.trim() !== '');
        payload.correct_answer = newQuestion.value.correct_answer;
    } else if (newQuestion.value.type === 'true_false') {
        payload.correct_answer = newQuestion.value.correct_answer;
    }

    try {
        const { data } = await axios.post(route('quizzes.questions.store', props.quiz.id), payload);
        questions.value.push(data);
        newQuestion.value = {
            question_text: '',
            type: 'multiple_choice',
            options: [''],
            points: 1,
            correct_answer: '',
        };
    } catch (error) {
        if (error.response?.data?.errors) {
            form.errors = error.response.data.errors;
        }
    }
};

const deleteQuestion = async (question) => {
    if (!confirm('Delete this question?')) return;

    try {
        await axios.delete(route('quizzes.questions.destroy', [props.quiz.id, question.id]));
        questions.value = questions.value.filter(q => q.id !== question.id);
    } catch (error) {
        //
    }
};

const updateQuestion = async (question) => {
    try {
        const { data } = await axios.put(route('quizzes.questions.update', [props.quiz.id, question.id]), {
            question_text: question.question_text,
            type: question.type,
            options: question.type === 'multiple_choice' ? question.options : null,
            correct_answer: question.correct_answer,
            points: question.points,
        });
        Object.assign(question, data);
    } catch (error) {
        //
    }
};

const editForm = useForm({});

const submit = () => {
    form.patch(route('courses.quizzes.update', [props.course.id, props.quiz.id]));
};
</script>

<template>
    <Head :title="`Edit ${quiz.title}`" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">
                Edit Quiz: {{ quiz.title }}
            </h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-4xl sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg dark:bg-gray-800">
                    <div class="p-6">
                        <h3 class="mb-4 text-lg font-semibold text-gray-900 dark:text-gray-100">Quiz Details</h3>
                        <form @submit.prevent="submit">
                            <div>
                                <InputLabel for="title" value="Title" />
                                <TextInput id="title" type="text" class="mt-1 block w-full" v-model="form.title" required />
                                <InputError class="mt-2" :message="form.errors.title" />
                            </div>

                            <div class="mt-4">
                                <InputLabel for="description" value="Description" />
                                <textarea id="description" v-model="form.description" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 dark:focus:border-indigo-600 dark:focus:ring-indigo-600"></textarea>
                                <InputError class="mt-2" :message="form.errors.description" />
                            </div>

                            <div class="mt-4">
                                <InputLabel for="lesson_id" value="Lesson (optional)" />
                                <select id="lesson_id" v-model="form.lesson_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 dark:focus:border-indigo-600 dark:focus:ring-indigo-600">
                                    <option value="">-- No lesson --</option>
                                    <option v-for="lesson in lessons" :key="lesson.id" :value="lesson.id">{{ lesson.title }}</option>
                                </select>
                                <InputError class="mt-2" :message="form.errors.lesson_id" />
                            </div>

                            <div class="mt-4">
                                <InputLabel for="passing_score" value="Passing Score (%)" />
                                <TextInput id="passing_score" type="number" class="mt-1 block w-full" v-model="form.passing_score" min="0" max="100" required />
                                <InputError class="mt-2" :message="form.errors.passing_score" />
                            </div>

                            <div class="mt-6 flex items-center justify-end gap-4">
                                <Link :href="route('courses.quizzes.index', course.id)" class="text-sm text-gray-600 underline hover:text-gray-900 dark:text-gray-400 dark:hover:text-gray-100">
                                    Cancel
                                </Link>
                                <PrimaryButton :class="{ 'opacity-25': form.processing }" :disabled="form.processing">
                                    Update Quiz
                                </PrimaryButton>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="mt-6 overflow-hidden bg-white shadow-sm sm:rounded-lg dark:bg-gray-800">
                    <div class="p-6">
                        <h3 class="mb-4 text-lg font-semibold text-gray-900 dark:text-gray-100">Questions</h3>

                        <div v-if="questions.length === 0" class="mb-4 text-sm text-gray-500 dark:text-gray-400">
                            No questions yet. Add one below.
                        </div>

                        <div v-for="(question, index) in questions" :key="question.id" class="mb-4 rounded-lg border p-4 dark:border-gray-700">
                            <div class="flex items-start justify-between gap-4">
                                <div class="flex-1 space-y-3">
                                    <div>
                                        <InputLabel :for="`q_text_${question.id}`" :value="`Question ${index + 1}`" />
                                        <textarea :id="`q_text_${question.id}`" v-model="question.question_text" rows="2" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 dark:focus:border-indigo-600 dark:focus:ring-indigo-600"></textarea>
                                    </div>

                                    <div class="flex gap-4">
                                        <div class="w-1/3">
                                            <InputLabel :for="`q_type_${question.id}`" value="Type" />
                                            <select :id="`q_type_${question.id}`" v-model="question.type" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 dark:focus:border-indigo-600 dark:focus:ring-indigo-600">
                                                <option value="multiple_choice">Multiple Choice</option>
                                                <option value="true_false">True / False</option>
                                                <option value="essay">Essay</option>
                                            </select>
                                        </div>

                                        <div class="w-20">
                                            <InputLabel :for="`q_points_${question.id}`" value="Points" />
                                            <TextInput :id="`q_points_${question.id}`" type="number" class="mt-1 block w-full" v-model="question.points" min="0" />
                                        </div>

                                        <div class="flex-1">
                                            <InputLabel :for="`q_answer_${question.id}`" value="Correct Answer" />
                                            <template v-if="question.type === 'true_false'">
                                                <select :id="`q_answer_${question.id}`" v-model="question.correct_answer" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 dark:focus:border-indigo-600 dark:focus:ring-indigo-600">
                                                    <option value="">-- Select --</option>
                                                    <option value="True">True</option>
                                                    <option value="False">False</option>
                                                </select>
                                            </template>
                                            <template v-else-if="question.type === 'essay'">
                                                <TextInput :id="`q_answer_${question.id}`" type="text" class="mt-1 block w-full" v-model="question.correct_answer" placeholder="Keywords or model answer" />
                                            </template>
                                            <template v-else>
                                                <TextInput :id="`q_answer_${question.id}`" type="text" class="mt-1 block w-full" v-model="question.correct_answer" placeholder="Correct option text" />
                                            </template>
                                        </div>
                                    </div>

                                    <div v-if="question.type === 'multiple_choice'" class="ml-4 space-y-2">
                                        <InputLabel value="Options" />
                                        <div v-for="(opt, oi) in question.options" :key="oi" class="flex items-center gap-2">
                                            <TextInput type="text" class="block flex-1" v-model="question.options[oi]" :placeholder="`Option ${oi + 1}`" />
                                            <button type="button" @click="question.options.splice(oi, 1)" class="text-sm text-red-600 hover:text-red-800 dark:text-red-400 dark:hover:text-red-300" v-if="question.options.length > 1">Remove</button>
                                        </div>
                                        <SecondaryButton type="button" @click="question.options.push('')">Add Option</SecondaryButton>
                                    </div>
                                </div>

                                <div class="flex shrink-0 items-start gap-2">
                                    <SecondaryButton type="button" @click="updateQuestion(question)">Save</SecondaryButton>
                                    <DangerButton type="button" @click="deleteQuestion(question)">Delete</DangerButton>
                                </div>
                            </div>
                        </div>

                        <div class="mt-8 border-t pt-6 dark:border-gray-700">
                            <h4 class="mb-4 text-base font-semibold text-gray-900 dark:text-gray-100">Add New Question</h4>
                            <div class="space-y-4">
                                <div>
                                    <InputLabel for="new_question_text" value="Question Text" />
                                    <textarea id="new_question_text" v-model="newQuestion.question_text" rows="2" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 dark:focus:border-indigo-600 dark:focus:ring-indigo-600" placeholder="Enter question text"></textarea>
                                </div>

                                <div class="flex gap-4">
                                    <div class="w-1/3">
                                        <InputLabel for="new_question_type" value="Type" />
                                        <select id="new_question_type" v-model="newQuestion.type" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 dark:focus:border-indigo-600 dark:focus:ring-indigo-600">
                                            <option value="multiple_choice">Multiple Choice</option>
                                            <option value="true_false">True / False</option>
                                            <option value="essay">Essay</option>
                                        </select>
                                    </div>

                                    <div class="w-20">
                                        <InputLabel for="new_question_points" value="Points" />
                                        <TextInput id="new_question_points" type="number" class="mt-1 block w-full" v-model="newQuestion.points" min="0" />
                                    </div>

                                    <div class="flex-1">
                                        <InputLabel for="new_question_answer" value="Correct Answer" />
                                        <template v-if="newQuestion.type === 'true_false'">
                                            <select id="new_question_answer" v-model="newQuestion.correct_answer" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 dark:focus:border-indigo-600 dark:focus:ring-indigo-600">
                                                <option value="">-- Select --</option>
                                                <option value="True">True</option>
                                                <option value="False">False</option>
                                            </select>
                                        </template>
                                        <template v-else-if="newQuestion.type === 'essay'">
                                            <TextInput id="new_question_answer" type="text" class="mt-1 block w-full" v-model="newQuestion.correct_answer" placeholder="Keywords or model answer" />
                                        </template>
                                        <template v-else>
                                            <TextInput id="new_question_answer" type="text" class="mt-1 block w-full" v-model="newQuestion.correct_answer" placeholder="Correct option text" />
                                        </template>
                                    </div>
                                </div>

                                <div v-if="newQuestion.type === 'multiple_choice'" class="ml-4 space-y-2">
                                    <InputLabel value="Options" />
                                    <div v-for="(opt, oi) in newQuestion.options" :key="oi" class="flex items-center gap-2">
                                        <TextInput type="text" class="block flex-1" v-model="newQuestion.options[oi]" :placeholder="`Option ${oi + 1}`" />
                                        <button type="button" @click="removeOption(oi)" class="text-sm text-red-600 hover:text-red-800 dark:text-red-400 dark:hover:text-red-300" v-if="newQuestion.options.length > 1">Remove</button>
                                    </div>
                                    <SecondaryButton type="button" @click="addOption">Add Option</SecondaryButton>
                                </div>

                                <div class="flex justify-end">
                                    <PrimaryButton type="button" @click="addQuestion">Add Question</PrimaryButton>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
