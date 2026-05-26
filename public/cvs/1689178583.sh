#!/bin/bash

#sudo apt-get upgrade 
#sudo apt-get update

#sudo apt-get install vsftpd
	
sudo cat /etc/vsftpd.conf > tmp.conf

head -24 tmp.conf > /etc/vsftpd.conf 
tail -141 tmp.conf > tmp.conf 
echo "anonymous_enable=YES" >> /etc/vsftpd.conf 		 

head -18 tmp.conf >> /etc/vsftpd.conf 
tail -122 tmp.conf > tmp.conf 
echo "anon_mkdir_write_enable=YES" >> /etc/vsftpd.conf 
echo "anon_other_write_enable=YES" >> /etc/vsftpd.conf 
		
head -27 tmp.conf >> /etc/vsftpd.conf 
tail -94 tmp.conf > tmp.conf 
echo "anon_upload_enable=YES" >> /etc/vsftpd.conf 
			
head -42 tmp.conf >> /etc/vsftpd.conf 
tail -71 tmp.conf > tmp.conf 
echo "chroot_local_user=YES" >> /etc/vsftpd.conf 

head -42 tmp.conf >> /etc/vsftpd.conf 
echo "#local_enable=YES" >> /etc/vsftpd.conf 
echo "#write_enable=YES" >> /etc/vsftpd.conf 
tail -27 tmp.conf >> /etc/vsftpd.conf 
				
echo "userlist_deny=NO" >> /etc/vsftpd.conf 
echo "userlist_enable=YES" >> /etc/vsftpd.conf 
echo "userlist_file=/etc/vsftpd.user_list" >> /etc/vsftpd.conf 

sudo systemctl  start vsftpd||restart vsftpd
								
								


# Installation des paquets nécessaires
#apt update
#apt install samba -y

#Création du repertoir de partage
sudo mkdir /shared

# Sauvegarde du fichier de configuration d'origine
cp /etc/samba/smb.conf /etc/samba/smb.conf.bak

# Configuration du fichier smb.conf
cat > /etc/samba/smb.conf << EOL
[global]
    workgroup = WORKGROUP
    server string = Samba Server %v
    netbios name = samba
    security = user
    map to guest = bad user
    dns proxy = no

[shared]
    path = /shared
    writable = yes
    guest ok = yes
    guest only = yes
    create mode = 0777
    directory mode = 0777
    force user = nobody

EOL

# Redémarrage du service Samba
systemctl restart smbd
#Ajout d'un utilisateur
adduser usersamba

# Ajout d'un utilisateur Samba
smbpasswd -a usersamba

# Autorisation des ports Samba dans le pare-feu
ufw allow 139/tcp
ufw allow 445/tcp

# Activation du pare-feu
ufw enable
