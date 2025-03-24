import discord
import glob
import os
import time
from discord.ext import commands

# Set up the bot with intents
intents = discord.Intents.default()
intents.message_content = True
intents.members = True

bot = commands.Bot(command_prefix='!', intents=intents)

bot.remove_command('help')

@bot.event
async def on_ready():
    print(f'{bot.user.name} has connected to Discord!')
    print(f'Bot is in {len(bot.guilds)} guilds')

@bot.event
async def on_message(message):
    # Don't respond to our own messages
    if message.author == bot.user:
        return
    
    if bot.user.mentioned_in(message) and message.mention_everyone is False:
        await message.reply("FECK OFF!")
        return
    
    if isinstance(message.channel, discord.DMChannel) and time.time() < 1742637600:
        await message.channel.send("FECK OFF!")
        return
    
    if isinstance(message.channel, discord.DMChannel) and not message.content.startswith('!'):
        await message.channel.send("DRINK?")
        return
    
    await bot.process_commands(message)

@bot.command(name='help')
async def help_command(ctx):
    """Display all available commands"""
    command_list = "**Available Commands:**\n"
    command_list += "!help - Display this help message\n"
    command_list += "!show [drink|brick|cup]"
    
    await ctx.send(command_list)

@bot.command(name='show')
async def show_file(ctx, filename=None):
    """Show a file from the images directory with any extension"""
    if not filename:
        await ctx.send("You need to provide a filename!")
        return
    
    if "." in filename:
        ext = filename.split(".")[-1]
        filename = ".".join(filename.split(".")[:-1])
    else:
        ext = "*"
    pattern = f"./images/{filename}.{ext}"
    matching_files = glob.glob(pattern)
    
    if matching_files:
        # Use the first matching file
       file_path = matching_files[0]
    try:
        file = discord.File(file_path)
        await ctx.send(file=file)
    except Exception as e:
        try:
            with open(file_path, 'r') as f:
                content = f.read()
            if len(content) > 1900:  # Discord has ~2000 char limit
                content = content[:1900] + "... (truncated)"
                
            await ctx.send(f"File content:\n```\n{content}\n```")
        except Exception as read_error:
            await ctx.send(f"Error sending file: {e}\nAlso failed to read content: {read_error}")
    else:
        await ctx.send("BRICK!")

import os

try:
    with open("/token.txt", "r") as f:
        TOKEN = f.read().strip()
        os.remove("/token.txt")

except FileNotFoundError:
    TOKEN = os.getenv("DISCORD_TOKEN")
    
if TOKEN:
    bot.run(TOKEN)
else:
    print("Error: No DISCORD_TOKEN environment variable found!")