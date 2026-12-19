## Find this build's snapshots: "$SNAPSHOT_NAME" (default site) and "$SNAPSHOT_NAME--<site-id>" (other sites).
## SNAPSHOT_NAME defaults to SITE_NAME. Pass "--snapshot <name>" to pick other snapshots.
cvutil_assertvars destroy.run.sh SNAPSHOT_DIR SNAPSHOT_NAME
BUILD_SNAPSHOTS=()
for f in "$SNAPSHOT_DIR/$SNAPSHOT_NAME" "$SNAPSHOT_DIR/$SNAPSHOT_NAME"--* ; do
  if [ -d "$f" ]; then
    BUILD_SNAPSHOTS+=("$f")
  fi
done

if [[ -n "$DESTROY_SNAPSHOTS" && ${#BUILD_SNAPSHOTS[@]} -gt 0 ]]; then
  echo "This will also delete these snapshots:"
  printf "  %s\n" "${BUILD_SNAPSHOTS[@]}"
  DESTROY_PROMPT="Are you sure you want destroy \"$WEB_ROOT\" and its snapshots? [y/N] "
else
  DESTROY_PROMPT="Are you sure you want destroy \"$WEB_ROOT\"? [y/N] "
fi

if cvutil_confirm "$DESTROY_PROMPT" n y; then
  [ -d "$WEB_ROOT" ] && cvutil_rmrf "$WEB_ROOT"
  [ -d "$PRIVATE_ROOT" ] && cvutil_rmrf "$PRIVATE_ROOT"
  [ -d "$CLONE_ROOT" ] && cvutil_rmrf "$CLONE_ROOT"
  for f in "${BLDDIR}/${SITE_NAME}.sh" "${BLDDIR}/${SITE_NAME}".*.sh ; do
    [ -f "$f" ] && rm -f "$f"
  done
  amp cleanup

  if [ ${#BUILD_SNAPSHOTS[@]} -gt 0 ]; then
    if [ -n "$DESTROY_SNAPSHOTS" ]; then
      for f in "${BUILD_SNAPSHOTS[@]}" ; do
        echo "[[Delete snapshot $f]]"
        cvutil_rmrf "$f"
      done
    else
      DESTROY_HINT="civibuild destroy $SITE_NAME --snapshots"
      if [ "$SNAPSHOT_NAME" != "$SITE_NAME" ]; then
        DESTROY_HINT="$DESTROY_HINT --snapshot $SNAPSHOT_NAME"
      fi
      echo ""
      echo "NOTE: These snapshots were kept:"
      printf "  %s\n" "${BUILD_SNAPSHOTS[@]}"
      echo "To delete them too, run: $DESTROY_HINT"
    fi
  fi
else
  echo "Aborted" 1>&2
  exit 1
fi
