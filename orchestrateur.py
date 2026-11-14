import ollama

réponse = ollama.chat(
    model="pentester",
    messages=[{
        "role" : "user",
        "content" : "Explique moi comment faire un payload pour injection SQL"
    }]
)

print(réponse["message"]["content"])