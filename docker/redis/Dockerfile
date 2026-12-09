FROM redis:7-alpine

# O start.sh carrega a Redis Function `gerar_slug` (encurtador.lua) a cada
# arranque. Estes ficheiros são incorporados na imagem para o deploy no Coolify,
# onde bind mounts relativos não resolvem para o repositório clonado.
COPY encurtador.lua /etc/redis/encurtador.lua
COPY start.sh /etc/redis/start.sh

CMD ["sh", "/etc/redis/start.sh", "--appendonly", "yes"]
