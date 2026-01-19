<script setup>
import { ref } from 'vue';
import ApplicationLogo from '@/Components/ApplicationLogo.vue';
import Dropdown from '@/Components/Dropdown.vue';
import DropdownLink from '@/Components/DropdownLink.vue';
import NavLink from '@/Components/NavLink.vue';
import ResponsiveNavLink from '@/Components/ResponsiveNavLink.vue';
import { Link } from '@inertiajs/vue3';
import Avatar from '@/Components/Avatar.vue'
import { computed } from 'vue'
import { usePage } from '@inertiajs/vue3'

const page = usePage()
const avatarUrl = computed(() =>
    page.props.auth?.user?.image
        ? route('user.avatar', { filename: page.props.auth.user.image })
        : null
)
defineProps({
    user: Object
})
function cerrarMenu() {
    showingNavigationDropdown.vue = false;
}

let showingNavigationDropdown= ref(false);
</script>

<template>
    <div>
        <div class="min-h-screen bg-gray-100">
            <nav class="border-b border-gray-100 bg-white">
                <!-- Primary Navigation Menu -->
                <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                    <div class="flex h-16 justify-between">
                        <div class="flex">
                            <!-- Logo -->
                            <div class="flex shrink-0 items-center">
                                <Link :href="route('dashboard')">
                                <img src="/img/logo.png" alt="Logo" class="h-9 w-auto" />

                                </Link>
                            </div>


                            <!-- Navigation Links -->
                            <!-- Logo + Nombre en móvil -->
                            <div class="flex items-center sm:hidden px-4 py-2">
                                <Link :href="route('dashboard')" class="flex items-center gap-x-2">
                                <span class="text-lg font-semibold text-gray-800">BrickNet</span>
                                </Link>
                            </div>

                            <!-- Nombre en desktop -->
                            <div class="hidden sm:flex space-x-6 sm:-my-px sm:ms-10">
                                <NavLink :href="route('dashboard')" :active="route().current('dashboard')"
                                    class="text-xl">
                                    BrickNet
                                </NavLink>
                            </div>


                        </div>

                        <div class="hidden sm:ms-6 sm:flex sm:items-center">
                            <ul class="flex  space-x-4 items-center px-2 py-2 text-sm sm:text-base">

                                <li class="nav-item">
                                    <Link class="nav-link text-sm sm:text-base " :href="route('dashboard')">Inicio
                                    </Link>
                                </li>
                                <li class="nav-item">
                                    <Link class="nav-link text-sm sm:text-base " :href="route('user.index')">Usuarios
                                    </Link>
                                </li>
                                <li class="nav-item">
                                    <Link class="nav-link text-sm sm:text-base" :href="route('user.favoritas')">
                                    Favoritos</Link>
                                </li>
                                <Link class="nav-link text-sm sm:text-base" :href="route('image.create')">
                                <span class="inline md:hidden">Subir Publicación</span>
                                <span class="hidden md:inline">Publicación</span>
                                </Link>

                                <li class="nav-item">
                                    <Link class="flex items-center gap-x-2" :href="route('config')">
                                    <avatar-component v-if="avatarUrl" :src="avatarUrl"
                                        class="h-8 w-8 sm:h-10 sm:w-10 rounded-full hide-tablet" />

                                    </Link>
                                </li>
                            </ul>
                            <!-- Settings Dropdown -->
                            <div class="relative ms-3">
                                <Dropdown align="right" width="48">
                                    <template #trigger>
                                        <span class="inline-flex rounded-md">
                                            <button type="button"
                                                class="inline-flex items-center rounded-md border border-transparent bg-white px-3 py-2 text-sm font-medium leading-4 text-gray-500 transition duration-150 ease-in-out hover:text-gray-700 focus:outline-none">
                                                {{ $page.props.auth.user.name }}

                                                <svg class="-me-0.5 ms-2 h-4 w-4" xmlns="http://www.w3.org/2000/svg"
                                                    viewBox="0 0 20 20" fill="currentColor">
                                                    <path fill-rule="evenodd"
                                                        d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                                        clip-rule="evenodd" />
                                                </svg>
                                            </button>
                                        </span>
                                    </template>
                                    <template #content>
                                        <DropdownLink :href="route('config')">
                                            Configuración
                                        </DropdownLink>


                                        <DropdownLink :href="route('logout')" method="post" as="button">
                                            Cerrar sesion
                                        </DropdownLink>
                                    </template>
                                </Dropdown>
                            </div>

                        </div>

                        <!-- Hamburger -->
                        <div class="-me-2 flex items-center sm:hidden">

                            <button @click="
                                showingNavigationDropdown =
                                !showingNavigationDropdown
                                "
                                class="inline-flex items-center justify-center rounded-md p-2 text-gray-400 transition duration-150 ease-in-out hover:bg-gray-100 hover:text-gray-500 focus:bg-gray-100 focus:text-gray-500 focus:outline-none">
                                <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                                    <path :class="{
                                        hidden: showingNavigationDropdown,
                                        'inline-flex':
                                            !showingNavigationDropdown,
                                    }" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 6h16M4 12h16M4 18h16" />
                                    <path :class="{
                                        hidden: !showingNavigationDropdown,
                                        'inline-flex':
                                            showingNavigationDropdown,
                                    }" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Responsive Navigation Menu -->
                <div :class="{ block: showingNavigationDropdown, hidden: !showingNavigationDropdown }"
                    class="sm:hidden bg-white shadow-md rounded-md mx-2 mt-2">



                    <!-- Responsive Settings Options -->
                    <div class="border-t border-gray-200 pb-1 pt-4">
                        <div class="px-4 text-sm flex items-center justify-between">
                            <!-- Texto alineado a la izquierda -->
                            <div class="flex flex-col">
                                <div class="text-base font-medium text-gray-800">
                                    {{ $page.props.auth.user.name }}
                                </div>
                                <div class="text-sm font-medium text-gray-500">
                                    {{ $page.props.auth.user.email }}
                                </div>
                            </div>

                            <!-- Avatar alineado a la derecha -->
                            <Link class="ml-4" :href="route('config')">
                            <avatar-component v-if="avatarUrl" :src="avatarUrl"
                                class="h-8 w-8 sm:h-10 sm:w-10 rounded-full hide-tablet" />
                            </Link>
                        </div>


                        <div class="mt-3 space-y-1">
                            <ResponsiveNavLink :href="route('dashboard')" :active="route().current('dashboard')"
                                class="text-sm">
                                Inicio
                            </ResponsiveNavLink>
                            <ResponsiveNavLink :href="route('user.index')" class="text-sm" >
                                Usuarios
                            </ResponsiveNavLink>
                            <ResponsiveNavLink :href="route('user.favoritas')" as="button" class="text-sm"
                                >
                                Favoritos
                            </ResponsiveNavLink>
                            <ResponsiveNavLink :href="route('image.create')" as="button" class="text-sm"
                              >
                                Subir Publiacion
                            </ResponsiveNavLink>

                            <ResponsiveNavLink :href="route('config')" class="text-sm" >
                                Configuración de perfil
                            </ResponsiveNavLink>
                            <ResponsiveNavLink :href="route('logout')" method="post" as="button" class="text-sm"
                               >
                                Cerrar sesión
                            </ResponsiveNavLink>
                        </div>
                    </div>
                </div>
            </nav>

            <!-- Page Heading -->
            <header class="bg-white shadow" v-if="$slots.header">
                <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
                    <slot name="header" />
                </div>
            </header>

            <!-- Page Content -->
            <main class="px-4 sm:px-6 lg:px-8">
                <slot />
            </main>

        </div>
    </div>
</template>
