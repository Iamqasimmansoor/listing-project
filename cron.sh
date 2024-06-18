#!/bin/bash

# Count the number of running instances of the command
sched_count=$(pgrep -u cpanel_username -c -f "artisan schedule:work")

if [[ "$sched_count" -lt 1 ]]; then
  # Run the command
  nohup php /home/cpanel_username/public_html/artisan schedule:work >/dev/null 2>&1 &
  echo "Scheduler Command executed."
elif [[ "$sched_count" -eq 0 ]]; then
  # Run the command one more time
  nohup php /home/cpanel_username/public_html/artisan schedule:work >/dev/null 2>&1 &
  echo "Scheduler Command executed again."
else
  echo "Scheduler  Command already running maximum times."
  echo "$sched_count"
fi