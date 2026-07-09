<script setup>
import { ref, onMounted, onUnmounted } from 'vue'
import { Head, Link } from '@inertiajs/vue3'

const props = defineProps({
  canLogin: Boolean,
  canRegister: Boolean,
  featuredCourses: {
    type: Array,
    default: () => []
  }
})

const scrolled = ref(false)
const mobileMenuOpen = ref(false)

const handleScroll = () => {
  scrolled.value = window.scrollY > 20
  const els = document.querySelectorAll('.parallax-float')
  const sy = window.scrollY
  els.forEach(el => {
    const speed = parseFloat(el.dataset.speed || 0.1)
    el.style.transform = `translateY(${sy * speed}px)`
  })
}

onMounted(() => window.addEventListener('scroll', handleScroll, { passive: true }))
onUnmounted(() => window.removeEventListener('scroll', handleScroll))

const features = [
  { icon: '🎯', title: 'Expert Instructors', description: 'Learn from industry professionals with years of real-world experience.' },
  { icon: '📚', title: 'Structured Curriculum', description: 'Well-organized courses designed to take you from beginner to expert.' },
  { icon: '🏆', title: 'Certificates', description: 'Earn verified certificates to showcase your achievements.' },
  { icon: '💻', title: 'Learn Anywhere', description: 'Access courses on desktop, tablet, or mobile — anytime, anywhere.' },
  { icon: '⏱', title: 'Self-Paced', description: 'Learn at your own speed with lifetime access to all course materials.' },
  { icon: '👨‍🎓', title: 'Community Support', description: 'Join a vibrant community of learners and mentors to help you succeed.' }
]

const testimonials = [
  { name: 'Sarah Johnson', role: 'Software Developer', quote: 'EduLearn transformed my career. The structured courses and expert instructors made learning to code accessible and enjoyable.' },
  { name: 'Michael Chen', role: 'Data Analyst', quote: 'The self-paced learning model allowed me to upskill while working full-time. I landed my dream job thanks to the data science track.' },
  { name: 'Priya Patel', role: 'UX Designer', quote: 'The community support is incredible. I never felt alone in my learning journey. Highly recommend to anyone starting out.' }
]

const stats = [
  { label: 'Students Enrolled', value: '50,000+' },
  { label: 'Courses Available', value: '1,200+' },
  { label: 'Expert Instructors', value: '300+' },
  { label: 'Countries Reached', value: '150+' }
]
</script>

<template>
  <Head title="Learn Without Limits - E-Learning Platform" />

  <div class="min-h-screen bg-white dark:bg-gray-900">
    <!-- Navigation -->
    <nav :class="[
      'fixed top-0 left-0 right-0 z-50 transition-all duration-300',
      scrolled ? 'bg-white/95 dark:bg-gray-900/95 backdrop-blur-md shadow-lg' : 'bg-transparent'
    ]">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16 lg:h-20">
          <!-- Logo -->
          <Link href="/" class="flex items-center space-x-2">
            <svg class="w-8 h-8 text-primary-600" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
              <rect width="32" height="32" rx="8" fill="currentColor" opacity="0.2"/>
              <path d="M16 6L6 12v8l10 6 10-6v-8L16 6z" stroke="currentColor" stroke-width="2" fill="none"/>
              <path d="M16 18a4 4 0 100-8 4 4 0 000 8z" stroke="currentColor" stroke-width="2" fill="none"/>
            </svg>
            <span :class="[
              'text-xl font-extrabold tracking-tight transition-colors duration-300',
              scrolled ? 'text-gray-900 dark:text-white' : 'text-white'
            ]">EduLearn</span>
          </Link>

          <!-- Desktop Nav -->
          <div class="hidden lg:flex items-center space-x-8">
            <Link href="/courses" :class="[
              'text-sm font-medium transition-colors duration-200',
              scrolled ? 'text-gray-700 hover:text-primary-600 dark:text-gray-300 dark:hover:text-primary-400' : 'text-white/90 hover:text-white'
            ]">Browse Courses</Link>
            <Link :href="route('become-instructor')" :class="[
              'text-sm font-medium transition-colors duration-200',
              scrolled ? 'text-gray-700 hover:text-primary-600 dark:text-gray-300 dark:hover:text-primary-400' : 'text-white/90 hover:text-white'
            ]">For Instructors</Link>

            <template v-if="canLogin">
              <Link href="/login" :class="[
                'text-sm font-medium transition-colors duration-200',
                scrolled ? 'text-gray-700 hover:text-primary-600 dark:text-gray-300 dark:hover:text-primary-400' : 'text-white/90 hover:text-white'
              ]">Log in</Link>
              <Link
                href="/register"
                :class="[
                  'px-5 py-2.5 rounded-lg text-sm font-semibold transition-all duration-200',
                  scrolled
                    ? 'bg-primary-600 text-white hover:bg-primary-700 shadow-md hover:shadow-lg'
                    : 'bg-white text-primary-700 hover:bg-primary-50'
                ]"
              >Register</Link>
            </template>
            <template v-else>
              <Link
                href="/dashboard"
                class="px-5 py-2.5 rounded-lg text-sm font-semibold bg-primary-600 text-white hover:bg-primary-700 transition-all duration-200 shadow-md hover:shadow-lg"
              >Dashboard</Link>
            </template>
          </div>

          <!-- Mobile hamburger -->
          <button
            @click="mobileMenuOpen = !mobileMenuOpen"
            class="lg:hidden p-2 rounded-lg transition-colors duration-200"
            :class="scrolled ? 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800' : 'text-white hover:bg-white/10'"
            aria-label="Toggle menu"
          >
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path v-if="!mobileMenuOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
              <path v-else stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
          </button>
        </div>
      </div>

      <!-- Mobile Menu -->
      <transition
        enter-active-class="transition-all duration-300 ease-out"
        enter-from-class="opacity-0 max-h-0"
        enter-to-class="opacity-100 max-h-96"
        leave-active-class="transition-all duration-200 ease-in"
        leave-from-class="opacity-100 max-h-96"
        leave-to-class="opacity-0 max-h-0"
      >
        <div v-if="mobileMenuOpen" class="lg:hidden overflow-hidden border-t border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 shadow-xl">
          <div class="px-4 py-4 space-y-3">
            <Link href="/courses" class="block px-4 py-3 rounded-lg text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800 transition-colors">Browse Courses</Link>
            <Link :href="route('become-instructor')" class="block px-4 py-3 rounded-lg text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800 transition-colors">For Instructors</Link>
            <template v-if="canLogin">
              <Link href="/login" class="block px-4 py-3 rounded-lg text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800 transition-colors">Log in</Link>
              <Link href="/register" class="block px-4 py-3 rounded-lg text-sm font-semibold text-center bg-primary-600 text-white hover:bg-primary-700 transition-colors">Register</Link>
            </template>
            <template v-else>
              <Link href="/dashboard" class="block px-4 py-3 rounded-lg text-sm font-semibold text-center bg-primary-600 text-white hover:bg-primary-700 transition-colors">Dashboard</Link>
            </template>
          </div>
        </div>
      </transition>
    </nav>

    <!-- Hero Section -->
    <section class="relative min-h-screen flex items-center overflow-hidden bg-gradient-to-br from-primary-600 via-primary-700 to-primary-900">
      <div class="absolute inset-0 opacity-10">
        <div class="parallax-float absolute top-20 left-10 w-72 h-72 bg-white rounded-full blur-3xl" data-speed="0.15"></div>
        <div class="parallax-float absolute bottom-20 right-20 w-96 h-96 bg-white rounded-full blur-3xl" data-speed="-0.1"></div>
        <div class="parallax-float absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[600px] h-[600px] bg-primary-400 rounded-full blur-3xl" data-speed="0.05"></div>
      </div>
      <div class="absolute inset-0 bg-[url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNjAiIGhlaWdodD0iNjAiIHZpZXdCb3g9IjAgMCA2MCA2MCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48ZyBmaWxsPSJub25lIiBmaWxsLXJ1bGU9ImV2ZW5vZGQiPjxnIGZpbGw9IiNmZmYiIGZpbGwtb3BhY2l0eT0iMC4wNSI+PGNpcmNsZSBjeD0iMzAiIGN5PSIzMCIgcj0iMiIvPjwvZz48L2c+PC9zdmc+')] opacity-40"></div>

      <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-32 lg:py-40">
        <div class="lg:grid lg:grid-cols-2 lg:gap-16 items-center">
          <div class="text-center lg:text-left">
            <div class="inline-flex items-center px-4 py-2 rounded-full bg-white/10 backdrop-blur-sm text-white/90 text-sm font-medium mb-8 border border-white/10">
              <span class="w-2 h-2 bg-green-400 rounded-full mr-2 animate-pulse"></span>
              Now enrolling for Spring 2026
            </div>
            <h1 class="text-4xl sm:text-5xl md:text-6xl lg:text-7xl font-extrabold text-white leading-tight tracking-tight">
              Learn Without
              <span class="text-transparent bg-clip-text bg-gradient-to-r from-yellow-300 to-orange-400">Limits</span>
            </h1>
            <p class="mt-6 text-lg sm:text-xl text-primary-100 max-w-xl mx-auto lg:mx-0 leading-relaxed">
              Access world-class education from top instructors. Start learning today and transform your future.
            </p>
            <div class="mt-10 flex flex-col sm:flex-row items-center justify-center lg:justify-start gap-4">
              <Link
                href="/courses"
                class="w-full sm:w-auto px-8 py-4 rounded-xl bg-white text-primary-700 font-bold text-base hover:bg-primary-50 transition-all duration-200 shadow-xl hover:shadow-2xl hover:-translate-y-0.5 text-center"
              >Browse Courses</Link>
              <Link
                :href="canLogin ? '/register' : '/courses/create'"
                class="w-full sm:w-auto px-8 py-4 rounded-xl border-2 border-white/30 text-white font-bold text-base hover:bg-white/10 transition-all duration-200 hover:border-white/50 text-center"
              >Start Teaching</Link>
            </div>
            <div class="mt-16 grid grid-cols-2 sm:grid-cols-4 gap-4 lg:gap-6">
              <div v-for="stat in stats.slice(0, 4)" :key="stat.label" class="rounded-xl border border-white/10 bg-white/5 backdrop-blur-sm px-4 py-4 text-center lg:text-left transition-all duration-300 hover:bg-white/10 hover:border-white/20">
                <div class="text-2xl sm:text-3xl font-extrabold text-white">{{ stat.value }}</div>
                <div class="text-sm text-primary-200 mt-1">{{ stat.label }}</div>
              </div>
            </div>
          </div>

          <!-- Hero Illustration -->
          <div class="hidden lg:block relative">
              <div class="relative w-full aspect-[4/3]">
                <div class="absolute top-8 right-8 w-full h-full bg-white/10 rounded-2xl border border-white/20 backdrop-blur-xl"></div>
                <div class="relative w-full h-full bg-gradient-to-br from-white/15 to-white/5 rounded-2xl border border-white/20 backdrop-blur-xl shadow-2xl p-8 flex flex-col justify-between">
                <div class="flex items-center justify-between">
                  <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 rounded-full bg-primary-400/30 flex items-center justify-center">
                      <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                      </svg>
                    </div>
                    <div>
                      <div class="text-white font-semibold text-sm">Advanced React</div>
                      <div class="text-primary-200 text-xs">Sarah Johnson</div>
                    </div>
                  </div>
                  <div class="text-white font-bold">$49.99</div>
                </div>
                <div class="space-y-4">
                  <div class="flex items-center space-x-2 text-white/80 text-sm">
                    <svg class="w-4 h-4 text-yellow-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                    <svg class="w-4 h-4 text-yellow-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                    <svg class="w-4 h-4 text-yellow-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                    <svg class="w-4 h-4 text-yellow-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                    <svg class="w-4 h-4 text-yellow-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                    <span class="text-white/80">(2,431)</span>
                  </div>
                  <div class="w-full bg-white/10 rounded-full h-2">
                    <div class="bg-gradient-to-r from-green-400 to-emerald-400 h-2 rounded-full" style="width: 75%"></div>
                  </div>
                  <div class="flex justify-between text-white/70 text-xs">
                    <span>15 of 20 lessons</span>
                    <span>75% complete</span>
                  </div>
                </div>
                <div class="flex -space-x-3">
                  <div v-for="i in 4" :key="i" class="w-10 h-10 rounded-full border-2 border-white/20 bg-gradient-to-br" :class="[
                    'from-primary-400 to-primary-600',
                    'from-purple-400 to-purple-600',
                    'from-emerald-400 to-emerald-600',
                    'from-amber-400 to-amber-600'
                  ][i-1]"></div>
                  <div class="w-10 h-10 rounded-full border-2 border-white/20 bg-white/10 flex items-center justify-center text-white text-xs font-bold">+2k</div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Wave divider -->
      <div class="absolute bottom-0 left-0 right-0">
        <svg viewBox="0 0 1440 120" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M0 120V60C240 0 480 0 720 30C960 60 1200 60 1440 30V120H0Z" fill="white" class="dark:fill-gray-900"/>
        </svg>
      </div>
    </section>

    <!-- Features Section — pulled up to overlap hero wave -->
    <section class="relative z-10 -mt-32 pt-16 pb-24 bg-white dark:bg-gray-900 rounded-t-[3rem] shadow-[0_-20px_60px_-15px_rgba(0,0,0,0.1)] dark:shadow-[0_-20px_60px_-15px_rgba(0,0,0,0.3)]">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-16">
          <span class="section-subtitle text-primary-600 dark:text-primary-400 font-semibold text-sm uppercase tracking-wider">Features</span>
          <h2 class="section-title mt-3 text-3xl sm:text-4xl font-extrabold text-gray-900 dark:text-white">Why Choose EduLearn?</h2>
          <p class="mt-4 text-lg text-gray-600 dark:text-gray-400">We provide everything you need to succeed in your learning journey.</p>
        </div>
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-8">
          <div v-for="feature in features" :key="feature.title" class="glass-card card-hover group p-8">
            <div class="w-14 h-14 rounded-2xl bg-primary-100 dark:bg-primary-900/50 flex items-center justify-center text-2xl mb-6 group-hover:scale-110 group-hover:bg-primary-200 dark:group-hover:bg-primary-800 transition-all duration-300">
              {{ feature.icon }}
            </div>
            <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-3">{{ feature.title }}</h3>
            <p class="text-gray-600 dark:text-gray-400 leading-relaxed">{{ feature.description }}</p>
          </div>
        </div>
      </div>
    </section>

    <!-- Featured Courses Section — pulled up into features -->
    <section class="relative z-20 -mt-24 pt-20 pb-24 bg-gray-50 dark:bg-gray-800/95 rounded-t-[3rem] shadow-[0_-20px_60px_-15px_rgba(0,0,0,0.08)] dark:shadow-[0_-20px_60px_-15px_rgba(0,0,0,0.3)]">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-16">
          <span class="section-subtitle text-primary-600 dark:text-primary-400 font-semibold text-sm uppercase tracking-wider">Courses</span>
          <h2 class="section-title mt-3 text-3xl sm:text-4xl font-extrabold text-gray-900 dark:text-white">Featured Courses</h2>
          <p class="mt-4 text-lg text-gray-600 dark:text-gray-400">Hand-picked courses to help you start learning today.</p>
        </div>

        <template v-if="featuredCourses.length">
          <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-8">
            <div v-for="course in featuredCourses" :key="course.id" class="glass-card card-hover group overflow-hidden">
              <div class="relative h-48 bg-gradient-to-br from-primary-500 to-primary-800 flex items-center justify-center overflow-hidden">
                <div v-if="course.thumbnail" class="absolute inset-0">
                  <img :src="course.thumbnail" :alt="course.title" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"/>
                </div>
                <div v-else class="text-white/30">
                  <svg class="w-16 h-16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                  </svg>
                </div>
                <div v-if="course.status" class="absolute top-4 left-4 px-3 py-1 rounded-full text-xs font-semibold bg-white/90 text-primary-700 backdrop-blur-sm">
                  {{ course.status }}
                </div>
                <div v-if="course.price" class="absolute top-4 right-4 px-3 py-1 rounded-full text-xs font-bold bg-primary-600 text-white">
                  ${{ course.price }}
                </div>
              </div>
              <div class="p-6">
                <div class="flex items-center space-x-2 mb-3">
                  <span v-if="course.category" class="px-2.5 py-1 rounded-md bg-primary-50 dark:bg-primary-900/30 text-primary-700 dark:text-primary-300 text-xs font-medium">{{ course.category.name }}</span>
                </div>
                <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-2 line-clamp-2 group-hover:text-primary-600 dark:group-hover:text-primary-400 transition-colors">{{ course.title }}</h3>
                <p class="text-sm text-gray-600 dark:text-gray-400 line-clamp-2 mb-4">{{ course.description }}</p>
                <div class="flex items-center justify-between pt-4 border-t border-gray-100 dark:border-gray-800">
                  <div class="flex items-center space-x-2">
                    <div class="w-8 h-8 rounded-full bg-gradient-to-br from-primary-400 to-primary-600 flex items-center justify-center text-white text-xs font-bold">
                      {{ course.instructor?.name?.charAt(0) || 'I' }}
                    </div>
                    <span class="text-sm font-medium text-gray-700 dark:text-gray-300">{{ course.instructor?.name || 'Instructor' }}</span>
                  </div>
                  <Link :href="route('courses.show', course.id)" class="text-sm font-semibold text-primary-600 dark:text-primary-400 hover:text-primary-700 dark:hover:text-primary-300 transition-colors">
                    View →
                  </Link>
                </div>
              </div>
            </div>
          </div>
          <div class="text-center mt-12">
            <Link href="/courses" class="btn-primary inline-flex items-center px-8 py-4 rounded-xl bg-primary-600 text-white font-bold hover:bg-primary-700 transition-all duration-200 shadow-lg hover:shadow-xl hover:-translate-y-0.5">
              View All Courses
              <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
              </svg>
            </Link>
          </div>
        </template>
        <div v-else class="text-center py-20">
          <svg class="w-20 h-20 mx-auto text-gray-300 dark:text-gray-600 mb-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
          </svg>
          <h3 class="text-2xl font-bold text-gray-400 dark:text-gray-500 mb-2">No featured courses yet</h3>
          <p class="text-gray-400 dark:text-gray-500">Check back soon for our latest offerings.</p>
        </div>
      </div>
    </section>

    <!-- Stats Section — overlapping courses -->
    <section class="relative z-30 -mt-16 bg-gradient-to-r from-primary-600 to-primary-800 py-20 overflow-hidden rounded-t-[3rem] shadow-[0_-20px_60px_-15px_rgba(0,0,0,0.2)]">
      <div class="absolute inset-0 opacity-10">
        <div class="parallax-float absolute -top-24 -left-24 w-96 h-96 bg-white rounded-full blur-3xl" data-speed="-0.08"></div>
        <div class="parallax-float absolute -bottom-24 -right-24 w-96 h-96 bg-white rounded-full blur-3xl" data-speed="0.12"></div>
      </div>
      <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-8 lg:gap-12">
          <div v-for="(stat, index) in stats" :key="stat.label" class="text-center group">
            <div class="text-4xl sm:text-5xl font-extrabold text-white mb-2 transition-all duration-500 group-hover:scale-110">{{ stat.value }}</div>
            <div class="text-primary-200 text-sm sm:text-base font-medium">{{ stat.label }}</div>
          </div>
        </div>
      </div>
    </section>

    <!-- Testimonials Section — pulled up over stats -->
    <section class="relative z-40 -mt-24 pt-24 pb-24 bg-white dark:bg-gray-900 rounded-t-[3rem] shadow-[0_-20px_60px_-15px_rgba(0,0,0,0.1)] dark:shadow-[0_-20px_60px_-15px_rgba(0,0,0,0.3)]">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-16">
          <span class="section-subtitle text-primary-600 dark:text-primary-400 font-semibold text-sm uppercase tracking-wider">Testimonials</span>
          <h2 class="section-title mt-3 text-3xl sm:text-4xl font-extrabold text-gray-900 dark:text-white">What Our Students Say</h2>
          <p class="mt-4 text-lg text-gray-600 dark:text-gray-400">Hear from our community of learners around the world.</p>
        </div>
        <div class="grid md:grid-cols-3 gap-8">
          <div v-for="(testimonial, index) in testimonials" :key="index" class="glass-card card-hover relative p-8">
            <div class="absolute top-6 right-6 text-4xl text-primary-200 dark:text-primary-800 opacity-50">"</div>
            <div class="flex items-center space-x-1 mb-6">
              <svg v-for="i in 5" :key="i" class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
              </svg>
            </div>
            <p class="text-gray-600 dark:text-gray-400 leading-relaxed mb-8 italic">"{{ testimonial.quote }}"</p>
            <div class="flex items-center space-x-4">
              <div class="w-12 h-12 rounded-full bg-gradient-to-br from-primary-400 to-primary-600 flex items-center justify-center text-white font-bold text-lg shrink-0">
                {{ testimonial.name.split(' ').map(n => n[0]).join('') }}
              </div>
              <div>
                <div class="font-semibold text-gray-900 dark:text-white">{{ testimonial.name }}</div>
                <div class="text-sm text-gray-500 dark:text-gray-400">{{ testimonial.role }}</div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- CTA Section — pulled up over testimonials -->
    <section class="relative z-50 -mt-24 py-28 bg-gradient-to-r from-primary-600 via-primary-700 to-primary-800 overflow-hidden rounded-t-[3rem] shadow-[0_-20px_60px_-15px_rgba(0,0,0,0.2)]">
      <div class="absolute inset-0">
        <div class="parallax-float absolute top-0 left-1/4 w-96 h-96 bg-primary-400 rounded-full blur-3xl opacity-30" data-speed="-0.1"></div>
        <div class="parallax-float absolute bottom-0 right-1/4 w-96 h-96 bg-primary-300 rounded-full blur-3xl opacity-30" data-speed="0.15"></div>
      </div>
      <div class="relative max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-white mb-6">Ready to Start Learning?</h2>
        <p class="text-xl text-primary-100 mb-10 max-w-2xl mx-auto">Join thousands of students already learning on our platform. Start your journey today.</p>
        <Link
          href="/register"
          class="inline-flex items-center px-10 py-4 rounded-xl bg-white/95 backdrop-blur-sm text-primary-700 font-bold text-lg hover:bg-white transition-all duration-200 shadow-2xl hover:shadow-3xl hover:-translate-y-0.5"
        >
          Get Started Free
          <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
          </svg>
        </Link>
      </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-12">
          <!-- About -->
          <div>
            <div class="flex items-center space-x-2 mb-6">
              <svg class="w-8 h-8 text-primary-400" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                <rect width="32" height="32" rx="8" fill="currentColor" opacity="0.2"/>
                <path d="M16 6L6 12v8l10 6 10-6v-8L16 6z" stroke="currentColor" stroke-width="2" fill="none"/>
                <path d="M16 18a4 4 0 100-8 4 4 0 000 8z" stroke="currentColor" stroke-width="2" fill="none"/>
              </svg>
              <span class="text-xl font-extrabold">EduLearn</span>
            </div>
            <p class="text-gray-400 leading-relaxed text-sm">Empowering learners worldwide with accessible, high-quality education from top instructors.</p>
          </div>

          <!-- Quick Links -->
          <div>
            <h3 class="text-sm font-semibold text-gray-300 uppercase tracking-wider mb-6">Quick Links</h3>
            <ul class="space-y-4">
              <li><Link href="/courses" class="text-gray-400 hover:text-white transition-colors text-sm">Browse Courses</Link></li>
              <li><Link :href="route('become-instructor')" class="text-gray-400 hover:text-white transition-colors text-sm">Become Instructor</Link></li>
              <li><Link href="/about" class="text-gray-400 hover:text-white transition-colors text-sm">About Us</Link></li>
              <li><Link href="/contact" class="text-gray-400 hover:text-white transition-colors text-sm">Contact</Link></li>
            </ul>
          </div>

          <!-- Support -->
          <div>
            <h3 class="text-sm font-semibold text-gray-300 uppercase tracking-wider mb-6">Support</h3>
            <ul class="space-y-4">
              <li><Link href="/help" class="text-gray-400 hover:text-white transition-colors text-sm">Help Center</Link></li>
              <li><Link href="/terms" class="text-gray-400 hover:text-white transition-colors text-sm">Terms of Service</Link></li>
              <li><Link href="/privacy" class="text-gray-400 hover:text-white transition-colors text-sm">Privacy Policy</Link></li>
              <li><Link href="/faq" class="text-gray-400 hover:text-white transition-colors text-sm">FAQ</Link></li>
            </ul>
          </div>

          <!-- Connect -->
          <div>
            <h3 class="text-sm font-semibold text-gray-300 uppercase tracking-wider mb-6">Connect</h3>
            <div class="flex space-x-4">
              <a href="#" class="w-10 h-10 rounded-lg bg-gray-800 hover:bg-primary-600 flex items-center justify-center transition-all duration-200 group" aria-label="Twitter">
                <svg class="w-5 h-5 text-gray-400 group-hover:text-white transition-colors" fill="currentColor" viewBox="0 0 24 24"><path d="M8.29 20.251c7.547 0 11.675-6.253 11.675-11.675 0-.178 0-.355-.012-.53A8.348 8.348 0 0022 5.92a8.19 8.19 0 01-2.357.646 4.118 4.118 0 001.804-2.27 8.224 8.224 0 01-2.605.996 4.107 4.107 0 00-6.993 3.743 11.65 11.65 0 01-8.457-4.287 4.106 4.106 0 001.27 5.477A4.072 4.072 0 012.8 9.713v.052a4.105 4.105 0 003.292 4.022 4.095 4.095 0 01-1.853.07 4.108 4.108 0 003.834 2.85A8.233 8.233 0 012 18.407a11.616 11.616 0 006.29 1.84"/></svg>
              </a>
              <a href="#" class="w-10 h-10 rounded-lg bg-gray-800 hover:bg-primary-600 flex items-center justify-center transition-all duration-200 group" aria-label="LinkedIn">
                <svg class="w-5 h-5 text-gray-400 group-hover:text-white transition-colors" fill="currentColor" viewBox="0 0 24 24"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>
              </a>
              <a href="#" class="w-10 h-10 rounded-lg bg-gray-800 hover:bg-primary-600 flex items-center justify-center transition-all duration-200 group" aria-label="GitHub">
                <svg class="w-5 h-5 text-gray-400 group-hover:text-white transition-colors" fill="currentColor" viewBox="0 0 24 24"><path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/></svg>
              </a>
              <a href="#" class="w-10 h-10 rounded-lg bg-gray-800 hover:bg-primary-600 flex items-center justify-center transition-all duration-200 group" aria-label="YouTube">
                <svg class="w-5 h-5 text-gray-400 group-hover:text-white transition-colors" fill="currentColor" viewBox="0 0 24 24"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
              </a>
            </div>
          </div>
        </div>
      </div>
      <div class="border-t border-gray-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
          <p class="text-center text-gray-500 text-sm">© 2026 EduLearn. All rights reserved.</p>
        </div>
      </div>
    </footer>
  </div>
</template>
