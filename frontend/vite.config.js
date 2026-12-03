import { defineConfig } from 'vite'
import vue from '@vitejs/plugin-vue'

export default defineConfig({
    plugins: [vue()],
    server: {
        host: true,
        port: 5173,
        watch: { usePolling: true }, // necessário para hot reload em volumes do Docker
        proxy: {
            // "nginx" é o nome do serviço no docker-compose
            '/api': { target: 'http://nginx', changeOrigin: true },
        },
    },
})