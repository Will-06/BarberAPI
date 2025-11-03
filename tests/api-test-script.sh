#!/bin/bash

# Colores para output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

echo -e "${YELLOW}🚀 Iniciando pruebas de la API Barbería${NC}\n"

BASE_URL="http://localhost:8000/api"
ADMIN_EMAIL="admin@barberia.com"
ADMIN_PASSWORD="password"
CLIENT_EMAIL="client@example.com"
CLIENT_PASSWORD="password"

# Función para hacer requests
make_request() {
    local method=$1
    local endpoint=$2
    local token=$3
    local data=$4
    
    if [ -z "$token" ]; then
        response=$(curl -s -X "$method" "$BASE_URL$endpoint" \
            -H "Content-Type: application/json" \
            -H "Accept: application/json" \
            -d "$data")
    else
        response=$(curl -s -X "$method" "$BASE_URL$endpoint" \
            -H "Authorization: Bearer $token" \
            -H "Content-Type: application/json" \
            -H "Accept: application/json" \
            -d "$data")
    fi
    
    echo "$response"
}

# Función para extraer valor de JSON
get_json_value() {
    local json=$1
    local key=$2
    echo "$json" | grep -o "\"$key\":\"[^\"]*\"" | cut -d'"' -f4
}

# 1. Login como Admin
echo -e "${YELLOW}1. Login como Administrador...${NC}"
admin_login=$(make_request "POST" "/login" "" "{\"email\":\"$ADMIN_EMAIL\",\"password\":\"$ADMIN_PASSWORD\"}")
admin_token=$(echo "$admin_login" | grep -o '"access_token":"[^"]*' | cut -d'"' -f4)

if [ -n "$admin_token" ]; then
    echo -e "${GREEN}✅ Login admin exitoso${NC}"
else
    echo -e "${RED}❌ Error en login admin${NC}"
    exit 1
fi

# 2. Obtener cortes de cabello
echo -e "\n${YELLOW}2. Obteniendo cortes de cabello...${NC}"
haircuts=$(make_request "GET" "/haircuts" "")
if echo "$haircuts" | grep -q "data"; then
    echo -e "${GREEN}✅ Cortes obtenidos exitosamente${NC}"
else
    echo -e "${RED}❌ Error obteniendo cortes${NC}"
fi

# 3. Crear un nuevo corte (admin)
echo -e "\n${YELLOW}3. Creando nuevo corte de cabello...${NC}"
new_haircut=$(make_request "POST" "/haircuts" "$admin_token" '{
    "name": "Corte de Prueba API",
    "description": "Corte creado mediante pruebas automáticas",
    "featured_image_url": "https://images.unsplash.com/photo-1503951914875-452c0e534e0e?w=400&h=400&fit=crop",
    "is_published": true
}')

if echo "$new_haircut" | grep -q "id"; then
    haircut_id=$(echo "$new_haircut" | grep -o '"id":[0-9]*' | cut -d':' -f2)
    echo -e "${GREEN}✅ Corte creado exitosamente (ID: $haircut_id)${NC}"
else
    echo -e "${RED}❌ Error creando corte${NC}"
fi

# 4. Registrar un nuevo cliente
echo -e "\n${YELLOW}4. Registrando nuevo cliente...${NC}"
client_register=$(make_request "POST" "/register" "" '{
    "name": "Cliente Prueba",
    "email": "cliente_prueba@example.com",
    "password": "password123",
    "password_confirmation": "password123"
}')

client_token=$(echo "$client_register" | grep -o '"access_token":"[^"]*' | cut -d'"' -f4)

if [ -n "$client_token" ]; then
    echo -e "${GREEN}✅ Cliente registrado exitosamente${NC}"
else
    echo -e "${RED}❌ Error registrando cliente${NC}"
fi

# 5. Crear una reseña
echo -e "\n${YELLOW}5. Creando reseña...${NC}"
if [ -n "$haircut_id" ] && [ -n "$client_token" ]; then
    review=$(make_request "POST" "/haircuts/$haircut_id/reviews" "$client_token" '{
        "rating": 5,
        "comment": "Excelente corte, muy recomendado!"
    }')
    
    if echo "$review" | grep -q "id"; then
        echo -e "${GREEN}✅ Reseña creada exitosamente${NC}"
    else
        echo -e "${RED}❌ Error creando reseña${NC}"
    fi
fi

# 6. Crear una cita
echo -e "\n${YELLOW}6. Creando cita...${NC}"
if [ -n "$haircut_id" ] && [ -n "$client_token" ]; then
    appointment=$(make_request "POST" "/appointments" "$client_token" "{
        \"haircut_id\": $haircut_id,
        \"appointment_date\": \"2024-12-25 14:30:00\"
    }")
    
    if echo "$appointment" | grep -q "id"; then
        appointment_id=$(echo "$appointment" | grep -o '"id":[0-9]*' | cut -d':' -f2)
        echo -e "${GREEN}✅ Cita creada exitosamente (ID: $appointment_id)${NC}"
    else
        echo -e "${RED}❌ Error creando cita${NC}"
    fi
fi

# 7. Aprobar cita (admin)
echo -e "\n${YELLOW}7. Aprobando cita...${NC}"
if [ -n "$appointment_id" ] && [ -n "$admin_token" ]; then
    approve=$(make_request "POST" "/appointments/$appointment_id/approve" "$admin_token" "")
    
    if echo "$approve" | grep -q "approved"; then
        echo -e "${GREEN}✅ Cita aprobada exitosamente${NC}"
    else
        echo -e "${RED}❌ Error aprobando cita${NC}"
    fi
fi

# 8. Obtener estadísticas (admin)
echo -e "\n${YELLOW}8. Obteniendo estadísticas...${NC}"
stats=$(make_request "GET" "/appointments/stats" "$admin_token")
if echo "$stats" | grep -q "total"; then
    echo -e "${GREEN}✅ Estadísticas obtenidas exitosamente${NC}"
    echo "📊 $stats"
else
    echo -e "${RED}❌ Error obteniendo estadísticas${NC}"
fi

echo -e "\n${GREEN}🎉 Pruebas completadas!${NC}"
